<?php
/**
 * PHPMailer RFC821 SMTP email transport class.
 *
 * @author    Chris Ryan
 * @author    Marcus Bointon <phpmailer@synchrosinteractive.com>
 * @license   http://www.gnu.org/copyleft/lesser.html GNU Lesser General Public License
 * @link      https://github.com/PHPMailer/PHPMailer
 */

namespace PHPMailer\PHPMailer;

class SMTP
{
    /**
     * The PHPMailer SMTP version number.
     *
     * @var string
     */
    public const VERSION = '6.9.1';

    /**
     * SMTP line break constant.
     *
     * @var string
     */
    public const LE = "\r\n";

    /**
     * The SMTP port to use if one is not specified.
     *
     * @var int
     */
    public const DEFAULT_PORT = 25;

    /**
     * The maximum line length allowed by RFC 2822 section 2.1.1.
     *
     * @var int
     */
    public const MAX_LINE_LENGTH = 998;

    /**
     * The maximum command line length allowed by RFC 2821 section 4.5.3.1.
     *
     * @var int
     */
    public const MAX_COMMAND_LENGTH = 512;

    /**
     * Debug level for no output.
     */
    public const DEBUG_OFF = 0;

    /**
     * Debug level for client output.
     */
    public const DEBUG_CLIENT = 1;

    /**
     * Debug level for server output.
     */
    public const DEBUG_SERVER = 2;

    /**
     * Debug level for connection output.
     */
    public const DEBUG_CONNECTION = 3;

    /**
     * Debug level for low-level output.
     */
    public const DEBUG_LOWLEVEL = 4;

    /**
     * The socket for the server connection.
     *
     * @var ?resource
     */
    protected $smtp_conn;

    /**
     * Error information, if any, for the last SMTP command.
     *
     * @var array
     */
    protected $error = [
        'error' => '',
        'detail' => '',
        'smtp_code' => '',
        'smtp_code_ex' => '',
    ];

    /**
     * The reply the server sent to the last command.
     *
     * @var string
     */
    protected $last_reply = '';

    /**
     * The PHPMailer instance that created this object.
     *
     * @var PHPMailer
     */
    protected $mailer;

    /**
     * The verbosity of debug output.
     *
     * @var int
     */
    public $do_debug = self::DEBUG_OFF;

    /**
     * How to handle debug output.
     *
     * @var string|callable
     */
    public $Debugoutput = 'echo';

    /**
     * Whether to use VERP.
     *
     * @var bool
     *
     * @see http://en.wikipedia.org/wiki/Variable_envelope_return_path
     * @see http://www.postfix.org/VERP_README.html
     */
    public $do_verp = false;

    /**
     * The timeout value for connection, in seconds.
     *
     * @var int
     */
    public $Timeout = 300;

    /**
     * The timeout value for connection, in seconds.
     *
     * @var int
     */
    public $Timelimit = 300;

    /**
     * The stream context options for the connection.
     *
     * @var array
     */
    protected $options = [];

    /**
     * The last response code from the server.
     *
     * @var int
     */
    protected $last_smtp_response_code = 0;

    /**
     * The last response string from the server.
     *
     * @var string
     */
    protected $last_smtp_response = '';

    /**
     * Constructor.
     *
     * @param PHPMailer $mailer The PHPMailer instance that created this object
     */
    public function __construct(PHPMailer $mailer = null)
    {
        $this->mailer = $mailer;
    }

    /**
     * Connect to an SMTP server.
     *
     * @param string $host    SMTP server host
     * @param int    $port    The port to connect to
     * @param int    $timeout How long to wait for connection
     * @param array  $options Stream context options
     *
     * @return bool
     */
    public function connect($host, $port = null, $timeout = 30, $options = [])
    {
        $this->setError('');
        if ($this->connected()) {
            $this->setError('Already connected to a server');

            return false;
        }
        if (null === $port) {
            $port = self::DEFAULT_PORT;
        }

        $this->smtp_conn = $this->getStream($host, $port, $timeout, $options);
        if ($this->smtp_conn === false) {
            return false;
        }

        $this->Timelimit = $timeout;

        $this->log_debug(
            'Connection: opening to ' . $host . ':' . $port .
            ', timeout=' . $timeout . ', options=' .
            var_export($options, true),
            self::DEBUG_CONNECTION
        );

        $this->last_reply = $this->get_lines();

        $this->last_smtp_response_code = (int) substr($this->last_reply, 0, 3);

        $this->log_debug('Connection: ' . $this->last_reply, self::DEBUG_CONNECTION);

        if ($this->last_smtp_response_code !== 220) {
            $this->setError('Connect failed');
            $this->edebug(
                'SMTP CONNECT FAILED: ' . $this->last_reply,
                self::DEBUG_CLIENT
            );
            $this->close();

            return false;
        }

        return true;
    }

    /**
     * Get a new socket connection.
     *
     * @param string $host
     * @param int    $port
     * @param int    $timeout
     * @param array  $options
     *
     * @return resource|false
     */
    protected function getStream($host, $port, $timeout, $options)
    {
        $this->setError('');
        $errstr = '';
        $errno = 0;
        //If this is an IPv6 address, we need to add brackets
        //But only if it's not already in brackets
        if (
            strpos($host, ':') !== false &&
            substr($host, 0, 1) !== '['
        ) {
            $host = '[' . $host . ']';
        }
        $this->log_debug(
            'Connection: new socket from ' . $host . ':' . $port,
            self::DEBUG_CONNECTION
        );
        // stream_socket_client() does not support the AUTH PLAIN mechanism,
        // so we need to create the socket manually and then enable crypto
        // This is not ideal, but it's the only way to support it.
        // It may also be required for NTLM authentication, but that has not been tested.
        $this->smtp_conn = @stream_socket_client(
            $host . ':' . $port,
            $errno,
            $errstr,
            $timeout,
            STREAM_CLIENT_CONNECT,
            stream_context_create($options)
        );
        if ($this->smtp_conn === false) {
            $this->setError('Could not connect to the server');
            $this->edebug(
                'SMTP ERROR: ' . $errstr . ' (' . $errno . ')',
                self::DEBUG_CLIENT
            );

            return false;
        }

        return $this->smtp_conn;
    }

    /**
     * Initiate a TLS (encrypted) session.
     *
     * @return bool
     */
    public function startTLS()
    {
        if (!$this->sendCommand('STARTTLS', 'STARTTLS', 220)) {
            return false;
        }

        // Begin encrypted connection
        // stream_socket_enable_crypto requires PHP 5.1+
        // It's not thread-safe, so suppress errors
        $crypto_ok = @stream_socket_enable_crypto(
            $this->smtp_conn,
            true,
            STREAM_CRYPTO_METHOD_TLS_CLIENT
        );
        if (!$crypto_ok) {
            $this->setError('Failed to start TLS');
            $this->edebug(
                'SMTP ERROR: ' . $this->getError()['error'],
                self::DEBUG_CLIENT
            );

            return false;
        }

        return true;
    }

    /**
     * Perform SMTP authentication.
     * Must be run after successfully connecting.
     *
     * @param string        $username
     * @param string        $password
     * @param string        $authtype
     * @param string        $realm
     * @param string        $workstation
     * @param string        $ntlmdomain
     * @param callable|null $oauth
     *
     * @return bool
     */
    public function authenticate(
        $username,
        $password,
        $authtype = 'LOGIN',
        $realm = '',
        $workstation = '',
        $ntlmdomain = '',
        $oauth = null
    )
    {
        if ($this->server_caps === null) {
            $this->setError('Authentication is not supported');
            $this->edebug('SMTP NOTICE: ' . $this->error['error'], self::DEBUG_CLIENT);

            return false;
        }

        if (!is_array($this->server_caps) || !array_key_exists('AUTH', $this->server_caps)) {
            $this->setError('Authentication is not supported');
            $this->edebug('SMTP NOTICE: ' . $this->error['error'], self::DEBUG_CLIENT);

            return false;
        }

        if (empty($authtype)) {
            $authtype = 'LOGIN';
        }

        $authtype = strtoupper($authtype);
        if (!is_array($this->server_caps['AUTH']) || !in_array($authtype, $this->server_caps['AUTH'], true)) {
            $this->setError("Authentication method \"$authtype\" is not supported");
            $this->edebug('SMTP NOTICE: ' . $this->error['error'], self::DEBUG_CLIENT);

            return false;
        }

        $this->edebug('AUTH ' . $authtype, self::DEBUG_CLIENT);

        switch ($authtype) {
            case 'PLAIN':
                // Start authentication
                if (!$this->sendCommand('AUTH', 'AUTH PLAIN', 334)) {
                    return false;
                }
                // Send encoded username and password
                if (!$this->sendCommand(
                    'User & Password',
                    base64_encode("\0" . $username . "\0" . $password),
                    235
                ))
                {
                    return false;
                }
                break;
            case 'LOGIN':
                // Start authentication
                if (!$this->sendCommand('AUTH', 'AUTH LOGIN', 334)) {
                    return false;
                }
                if (!$this->sendCommand('Username', base64_encode($username), 334)) {
                    return false;
                }
                if (!$this->sendCommand('Password', base64_encode($password), 235)) {
                    return false;
                }
                break;
            case 'CRAM-MD5':
                // Start authentication
                if (!$this->sendCommand('AUTH CRAM-MD5', 'AUTH CRAM-MD5', 334)) {
                    return false;
                }
                // Get the challenge
                $challenge = base64_decode(substr($this->last_reply, 4));

                // Build the response
                $response = $username . ' ' . $this->hmac_md5($challenge, $password);

                // Send encoded response
                return $this->sendCommand('User & Password', base64_encode($response), 235);
            case 'NTLM':
                /*
                 * NTLM authentication is a multi-step process.
                 * The server sends a challenge, the client responds, and the server
                 * may or may not send a final challenge.
                 * This implementation is based on the documentation at
                 * https://docs.microsoft.com/en-us/openspecs/exchange_server_protocols/ms-oxsmtp/
                 * and the PEAR Net_SMTP library.
                 */
                if (!extension_loaded('mcrypt') && !extension_loaded('openssl')) {
                    $this->setError('NTLM authentication requires the Mcrypt or OpenSSL extension');
                    $this->edebug('SMTP NOTICE: ' . $this->error['error'], self::DEBUG_CLIENT);

                    return false;
                }
                // The server may or may not send an initial challenge
                $this->sendCommand('AUTH NTLM', 'AUTH NTLM', [334, 235]);

                if ($this->last_smtp_response_code === 334) {
                    $ntlm_client = new NTLM();
                    $challenge = substr($this->last_reply, 4);
                    $message = $ntlm_client->createType1Message($workstation, $ntlmdomain);
                    if (!$this->sendCommand('NTLM', base64_encode($message), 334)) {
                        return false;
                    }

                    $challenge = substr($this->last_reply, 4);
                    $message = $ntlm_client->createType3Message(
                        $username,
                        $password,
                        base64_decode($challenge),
                        $workstation,
                        $ntlmdomain
                    );

                    return $this->sendCommand('NTLM', base64_encode($message), 235);
                }
                break;
            case 'XOAUTH2':
                //The OAuth instance is set either directly by the user or
                //created during the EHLO sequence.
                if (null === $oauth) {
                    return false;
                }
                $this->sendCommand('AUTH', 'AUTH XOAUTH2', [235, 334]);

                $oauth_string = $oauth->getOauth64();
                if ($this->last_smtp_response_code === 334) {
                    //The server requested a client response, as it should
                    //We need to send it a blank line to continue
                    $this->sendCommand('XOAUTH2', '', 334);
                } elseif ($this->last_smtp_response_code === 235) {
                    //The server accepted the authentication string immediately
                    return true;
                } else {
                    //Some other error
                    return false;
                }
                if (!$this->sendCommand('XOAUTH2', $oauth_string, 235)) {
                    $this->edebug(
                        'XOAUTH2 authentication failed: ' . $this->getError()['error'],
                        self::DEBUG_CLIENT
                    );

                    return false;
                }
                break;
            default:
                $this->setError("Unknown authentication method: $authtype");
                $this->edebug('SMTP NOTICE: ' . $this->error['error'], self::DEBUG_CLIENT);

                return false;
        }

        return true;
    }

    /**
     * Calculate an HMAC-MD5 digest.
     * Works like hash_hmac('md5', $data, $key)
     * in case that function is not available.
     *
     * @param string $data The data to have a digest generated for
     * @param string $key  The key to generate the digest with
     *
     * @return string
     */
    protected function hmac_md5($data, $key)
    {
        if (function_exists('hash_hmac')) {
            return hash_hmac('md5', $data, $key);
        }

        // The following code adapted from
        // http://www.php.net/manual/en/function.mhash.php
        // by Jack D'Aurizio <jacques.daurizio@polito.it>
        // Some bugs fixed by Vincent Dejeux <vincent.dejeux@laposte.net>
        $bytelen = 64; // byte length for md5
        if (strlen($key) > $bytelen) {
            $key = pack('H*', md5($key));
        }
        $key = str_pad($key, $bytelen, "\0");
        $ipad = str_pad('', $bytelen, "\x36");
        $opad = str_pad('', $bytelen, "\x5c");
        $k_ipad = $key ^ $ipad;
        $k_opad = $key ^ $opad;

        return md5($k_opad . pack('H*', md5($k_ipad . $data)));
    }

    /**
     * Check if connected to an SMTP server.
     *
     * @return bool
     */
    public function connected()
    {
        return is_resource($this->smtp_conn) && !feof($this->smtp_conn);
    }

    /**
     * Close the connection to the SMTP server.
     */
    public function close()
    {
        $this->setError('');
        $this->server_caps = null;
        if ($this->connected()) {
            //Close the connection
            @fclose($this->smtp_conn);
            $this->smtp_conn = null; //Makes for a cleaner var_dump
            $this->log_debug('Connection: closed', self::DEBUG_CONNECTION);
        }
    }

    /**
     * Read the SMTP server's response.
     * Either before sending a command or after.
     * If the server response has multiple lines,
     * the string is implode with `self::LE` string separator.
     *
     * @param bool $timed
     *
     * @return string
     */
    public function get_lines($timed = false)
    {
        if (!is_resource($this->smtp_conn)) {
            return '';
        }

        if ($timed) {
            //It's a separate read on a new connection
            //so give it a long time to respond, or at least as long as the main timeout
            stream_set_timeout($this->smtp_conn, $this->Timeout);
            $this->Timelimit = $this->Timeout;
        }

        $lines = [];
        $data = '';
        $endtime = 0;
        if ($timed) {
            $endtime = time() + $this->Timelimit;
        }

        while (is_resource($this->smtp_conn) && !feof($this->smtp_conn)) {
            $str = @fgets($this->smtp_conn, self::MAX_COMMAND_LENGTH);
            $this->log_debug('SERVER -> CLIENT: ' . trim($str), self::DEBUG_SERVER);
            $data .= $str;
            //In case of multi-line responses, build them up into a single string
            if (
                !isset($str[3]) or
                (isset($str[3]) && $str[3] !== ' ')
            ) {
                //No space after the numeric code means it's a multi-line response
                //So we have to wait for the final line of the response, which will have the space
                //However, some servers give exceptions straight away, and we need to catch these
                //by checking the code, otherwise we will time out.
                //For example, with an invalid recipient, we can get:
                //250-ok
                //250-ok
                //550-invalid recipient
                //250-ok
                //So we have to stop reading when we get an error code,
                //unless it's an authentication challenge.
                $code = (int) substr($str, 0, 3);
                if ($code >= 400 && $code !== 334) {
                    $this->last_smtp_response_code = $code;
                    $this->last_smtp_response = $str;
                    break;
                }
                continue;
            }

            //If we are in a timed read, and it's taken too long, give up
            if ($timed && time() > $endtime) {
                $this->log_debug(
                    'Connection: timed out',
                    self::DEBUG_CONNECTION
                );
                break;
            }

            //If we have a line, add it to the list
            $lines[] = $str;

            //If it's the end of a multi-line response, break out of the loop
            if (substr($str, 3, 1) === ' ') {
                break;
            }
        }

        //If we don't have a line, and we're not at the end of the file,
        //the connection is probably dead
        if (count($lines) === 0 && feof($this->smtp_conn)) {
            $this->log_debug(
                'Connection: closed by server',
                self::DEBUG_CONNECTION
            );
            $this->close();

            return '';
        }

        return rtrim(implode('', $lines));
    }

    /**
     * Send an SMTP command.
     * For debugging if required.
     *
     * @param string   $command       The command to send
     * @param string   $commandstring The command string to send
     * @param int|array $expect       The numeric return code(s) to expect
     *
     * @return bool
     *
     * @see    SMTP::sendCommand()
     */
    public function sendCommand($command, $commandstring, $expect)
    {
        $this->setError('');
        if (!$this->connected()) {
            $this->setError('Called ' . $command . ' without being connected');

            return false;
        }
        //Discard any remaining input
        //There shouldn't be any, but this is a safety precaution
        while (fgets($this->smtp_conn, self::MAX_LINE_LENGTH)) {
            //Do nothing
        }

        if (
            strpos($commandstring, "\n") !== false or
            strpos($commandstring, "\r") !== false
        ) {
            $this->setError("Command \"$command\" contained line breaks");

            return false;
        }

        $this->client_send($commandstring . self::LE);
        $this->last_reply = $this->get_lines();
        $this->last_smtp_response_code = (int) substr($this->last_reply, 0, 3);
        $this->last_smtp_response = substr($this->last_reply, 4);

        if (is_array($expect)) {
            if (!in_array($this->last_smtp_response_code, $expect, true)) {
                $this->setError(
                    "$command command failed",
                    implode(', ', $expect),
                    $this->last_smtp_response_code,
                    $this->last_smtp_response
                );
                $this->edebug(
                    'SMTP ERROR: ' . $this->error['error'] . ': ' . $this->last_reply,
                    self::DEBUG_CLIENT
                );

                return false;
            }
        } elseif ($this->last_smtp_response_code !== $expect) {
            $this->setError(
                "$command command failed",
                $expect,
                $this->last_smtp_response_code,
                $this->last_smtp_response
            );
            $this->edebug(
                'SMTP ERROR: ' . $this->error['error'] . ': ' . $this->last_reply,
                self::DEBUG_CLIENT
            );

            return false;
        }

        $this->setError('');

        return true;
    }

    /**
     * Send the HELO command to the SMTP server.
     * This is the first command sent to the server, and is required by RFC2821.
     * If the server returns a 250 response, the connection is considered to be established.
     * This method also sends the EHLO command, which is an extended version of HELO.
     * If the server supports EHLO, it will return a list of its capabilities.
     *
     * @param string $host The host name or IP to connect to
     *
     * @return bool
     */
    public function hello($host)
    {
        return $this->ehlo($host);
    }

    /**
     * Send the EHLO command to the SMTP server.
     * This is an extended version of the HELO command, which is used to
     * discover the server's capabilities.
     *
     * @param string $host The host name or IP to connect to
     *
     * @return bool
     */
    public function ehlo($host)
    {
        $this->server_caps = null;
        if (!$this->sendCommand('EHLO', 'EHLO ' . $host, 250)) {
            $this->setError('EHLO not accepted from server');
            $this->edebug(
                'SMTP NOTICE: ' . $this->error['error'],
                self::DEBUG_CLIENT
            );
            if ($this->last_smtp_response_code === 501) {
                //The server probably doesn't support EHLO
                //so we'll try HELO instead.
                return $this->helo($host);
            }

            return false;
        }
        $this->parseHelloFields('EHLO');
        if (isset($this->server_caps['AUTH']) && is_string($this->server_caps['AUTH'])) {
            $this->server_caps['AUTH'] = explode(' ', $this->server_caps['AUTH']);
        }

        return true;
    }

    /**
     * Send the HELO command to the SMTP server.
     * This is an older version of the EHLO command, and is used by servers
     * that do not support the extended version.
     *
     * @param string $host The host name or IP to connect to
     *
     * @return bool
     */
    protected function helo($host)
    {
        $this->server_caps = null;
        if (!$this->sendCommand('HELO', 'HELO ' . $host, 250)) {
            $this->setError('HELO not accepted from server');
            $this->edebug(
                'SMTP NOTICE: ' . $this->error['error'],
                self::DEBUG_CLIENT
            );

            return false;
        }
        $this->parseHelloFields('HELO');

        return true;
    }

    /**
     * Parse the response to a HELO/EHLO command.
     * Store the capabilities returned for later use.
     *
     * @param string $type
     */
    protected function parseHelloFields($type)
    {
        $this->server_caps = [];
        $lines = explode("\n", $this->last_reply);

        foreach ($lines as $n => $s) {
            $s = trim(substr($s, 4));
            if (empty($s)) {
                continue;
            }
            $fields = explode(' ', $s);
            if (!empty($fields)) {
                if (!$n) {
                    $name = $type;
                    $fields = $fields[0];
                } else {
                    $name = array_shift($fields);
                    if ($name === 'SIZE') {
                        $fields = ($fields) ? $fields[0] : 0;
                    }
                }
                $this->server_caps[$name] = ($fields ? $fields : true);
            }
        }
    }

    /**
     * Send the MAIL FROM command to the server.
     * This is a required command, and is used to tell the server who the message is from.
     *
     * @param string $from The email address of the sender
     *
     * @return bool
     */
    public function mail($from)
    {
        $this->setError('');
        $useVerp = ($this->do_verp ? ' XVERP' : '');

        return $this->sendCommand(
            'MAIL FROM',
            'MAIL FROM:<' . $from . '>' . $useVerp,
            250
        );
    }

    /**
     * Send the QUIT command to the server.
     * This is a required command, and is used to tell the server that the
     * client is finished sending commands.
     *
     * @return bool
     */
    public function quit()
    {
        if ($this->sendCommand('QUIT', 'QUIT', 221)) {
            $this->close();

            return true;
        }

        return false;
    }

    /**
     * Send the RCPT TO command to the server.
     * This is a required command, and is used to tell the server who the message is to.
     *
     * @param string $to The email address of the recipient
     *
     * @return bool
     */
    public function recipient($to)
    {
        $this->setError('');
        if (!$this->sendCommand('RCPT TO', 'RCPT TO:<' . $to . '>', [250, 251])) {
            $this->setError(
                'Recipient <' . $to . '> failed: ' .
                $this->last_smtp_response_code . ' ' . $this->last_smtp_response
            );

            return false;
        }

        return true;
    }

    /**
     * Send the RSET command to the server.
     * This is a required command, and is used to tell the server to reset the
     * current mail transaction.
     *
     * @return bool
     */
    public function reset()
    {
        return $this->sendCommand('RSET', 'RSET', 250);
    }

    /**
     * Send the DATA command to the server.
     * This is a required command, and is used to tell the server that the
     * client is ready to send the message body.
     *
     * @param string $msg_data The message body
     *
     * @return bool
     */
    public function data($msg_data)
    {
        if (!$this->sendCommand('DATA', 'DATA', 354)) {
            return false;
        }

        // The server is ready to accept data!
        // According to RFC 821, data must be terminated by a CRLF.CRLF
        // we change the last "dot" of the message to a "double-dot"
        // so the real end of message "dot" won't be matched by the server
        $msg_data = str_replace("\r\n.", "\r\n..", $msg_data);

        return $this->sendCommand('DATA', $msg_data . self::LE . '.', 250);
    }

    /**
     * Send the NOOP command to the server.
     * This is an optional command, and is used to keep the connection alive.
     *
     * @return bool
     */
    public function noop()
    {
        return $this->sendCommand('NOOP', 'NOOP', 250);
    }

    /**
     * Get the error information for the last command.
     *
     * @return array
     */
    public function getError()
    {
        return $this->error;
    }

    /**
     * Get the last reply from the server.
     *
     * @return string
     */
    public function getLastReply()
    {
        return $this->last_reply;
    }

    /**
     * Get the last response code from the server.
     *
     * @return int
     */
    public function getLastResponseCode()
    {
        return $this->last_smtp_response_code;
    }

    /**
     * Get the last response string from the server.
     *
     * @return string
     */
    public function getLastResponse()
    {
        return $this->last_smtp_response;
    }

    /**
     * Set the error information.
     *
     * @param string $msg
     * @param string $detail
     * @param string $smtp_code
     * @param string $smtp_code_ex
     */
    protected function setError($msg, $detail = '', $smtp_code = '', $smtp_code_ex = '')
    {
        $this->error = [
            'error' => $msg,
            'detail' => $detail,
            'smtp_code' => $smtp_code,
            'smtp_code_ex' => $smtp_code_ex,
        ];
    }

    /**
     * Set the verbosity of the debug output.
     *
     * @param int $level
     */
    public function setDebugLevel($level)
    {
        $this->do_debug = $level;
    }

    /**
     * Get the verbosity of the debug output.
     *
     * @return int
     */
    public function getDebugLevel()
    {
        return $this->do_debug;
    }

    /**
     * Set the debug output handler.
     *
     * @param string|callable $method
     */
    public function setDebugOutput($method)
    {
        $this->Debugoutput = $method;
    }

    /**
     * Get the debug output handler.
     *
     * @return string|callable
     */
    public function getDebugOutput()
    {
        return $this->Debugoutput;
    }

    /**
     * Send a debug message.
     *
     * @param string $str
     * @param int    $level
     */
    protected function edebug($str, $level)
    {
        if ($this->do_debug >= $level) {
            if (is_callable($this->Debugoutput)) {
                call_user_func($this->Debugoutput, $str, $level);
            } else {
                //Default to echo
                echo $str . self::LE;
            }
        }
    }

    /**
     * Log a debug message.
     *
     * @param string $str
     * @param int    $level
     */
    protected function log_debug($str, $level)
    {
        if ($this->do_debug >= $level) {
            $this->edebug($str, $level);
        }
    }

    /**
     * Send a command to the client.
     *
     * @param string $str
     */
    protected function client_send($str)
    {
        $this->log_debug('CLIENT -> SERVER: ' . rtrim($str, self::LE), self::DEBUG_CLIENT);
        @fwrite($this->smtp_conn, $str);
    }
}
