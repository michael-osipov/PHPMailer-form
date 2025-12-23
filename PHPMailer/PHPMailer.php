<?php
/**
 * PHPMailer - A full-featured email creation and transfer class for PHP.
 *
 * @author    Marcus Bointon (Synchro/coolbru) <phpmailer@synchrosinteractive.com>
 * @author    Jim Jagielski (jimjag) <jimjag@gmail.com>
 * @author    Andy Prevost (codeworxtech) <codeworxtech@users.sourceforge.net>
 * @author    Brent R. Matzelle (original founder)
 *
 * @copyright 2001-2022, Brent R. Matzelle
 * @copyright 2010-2022, Marcus Bointon
 * @copyright 2019-2022, Jim Jagielski
 *
 * @license   http://www.gnu.org/copyleft/lesser.html GNU Lesser General Public License
 * @link      https://github.com/PHPMailer/PHPMailer
 */

namespace PHPMailer\PHPMailer;

/**
 * PHPMailer - A full-featured email creation and transfer class for PHP.
 *
 * @property string $Version
 * @property int    $Priority
 * @property string $CharSet
 * @property string $ContentType
 * @property string $Encoding
 * @property string $ErrorInfo
 * @property string $From
 * @property string $FromName
 * @property string $Sender
 * @property string $Subject
 * @property string $Body
 * @property string $AltBody
 * @property string $Ical
 * @property-read string $MIMEBody
 * @property-read string $MIMEHeader
 * @property-read string $SentMIMEMessage
 * @property string $MessageID
 * @property string $MessageDate
 * @property int    $WordWrap
 * @property string $Mailer
 * @property string $Sendmail
 * @property bool   $UseSendmailOptions
 * @property string $PluginDir
 * @property string $ConfirmReadingTo
 * @property string $Hostname
 * @property string $Helo
 * @property int    $Timeout
 * @property bool   $DSN
 * @property string $Debugoutput
 * @property int    $SMTPDebug
 * @property bool   $SMTPAutoTLS
 * @property array  $SMTPMoreOptions
 * @property string $SMTPSecure
 * @property array  $SMTPOptions
 * @property bool   $SMTPKeepAlive
 * @property string $Host
 * @property int    $Port
 * @property bool   $AuthType
 * @property bool   $SMTPAuth
 * @property string $Username
 * @property string $Password
 * @property string $Realm
 * @property string $Workstation
 * @property string $NTLMDomain
 * @property callable $oauth
 * @property string $DKIM_domain
 * @property string $DKIM_private
 * @property string $DKIM_private_string
 * @property string $DKIM_selector
 * @property string $DKIM_passphrase
 * @property string $DKIM_identity
 * @property bool   $AllowEmpty
 * @property string $XMailer
 * @property callable $action_function
 * @property string $SingleTo
 */
class PHPMailer
{
    /**
     * The PHPMailer Version number.
     *
     * @var string
     */
    public const VERSION = '6.9.1';

    /**
     * Email priority.
     * Options: null (default), 1 = High, 3 = Normal, 5 = Low.
     *
     * @var int
     */
    public $Priority;

    /**
     * The character set of the message.
     *
     * @var string
     */
    public $CharSet = self::CHARSET_ISO8859_1;

    /**
     * The character set to encode subject and address strings in.
     * If not set, use CharSet.
     *
     * @var string
     */
    public $EncodingCharSet;

    /**
     * The MIME Content-type of the message.
     *
     * @var string
     */
    public $ContentType = self::CONTENT_TYPE_TEXT_PLAIN;

    /**
     * The message's MIME encoding.
     * Options: "8bit", "7bit", "binary", "base64", and "quoted-printable".
     *
     * @var string
     */
    public $Encoding = '8bit';

    /**
     * Holds the most recent mailer error message.
     *
     * @var string
     */
    public $ErrorInfo = '';

    /**
     * The From email address for the message.
     *
     * @var string
     */
    public $From = 'root@localhost';

    /**
     * The From name of the message.
     *
     * @var string
     */
    public $FromName = 'Root User';

    /**
     * The Sender email address for the message.
     * If not empty, will be sent via -f to sendmail or as the 'MAIL FROM' value over SMTP.
     *
     * @var string
     */
    public $Sender = '';

    /**
     * The subject of the message.
     *
     * @var string
     */
    public $Subject = '';

    /**
     * An HTML or plain text message body.
     * If HTML, contain a complete HTML document, including `<html>`, `<head>`, and `<body>` tags.
     *
     * @var string
     */
    public $Body = '';

    /**
     * The plain-text message body.
     * This body can be read by mail clients that do not have HTML email capability such as mutt & Eudora.
     * Clients that can read HTML will view the normal Body.
     *
     * @var string
     */
    public $AltBody = '';

    /**
     * An iCal message part body.
     * Only supported in simple alt or alt_inline message types
     * To generate iCal event structures, use classes like EasyPeasyICS or iCalcreator.
     *
     * @see http://sprain.ch/blog/downloads/php-class-easypeasyics-create-ical-files-with-php/
     * @see http://kigkonsult.se/iCalcreator/
     *
     * @var string
     */
    public $Ical = '';

    /**
     * The complete compiled MIME message body.
     *
     * @var string
     *
     * @deprecated This is a readonly property.
     */
    protected $MIMEBody = '';

    /**
     * The complete compiled MIME message headers.
     *
     * @var string
     *
     * @deprecated This is a readonly property.
     */
    protected $MIMEHeader = '';

    /**
     * The complete sent MIME message (including headers).
     *
     * @var string
     *
     * @deprecated This is a readonly property.
     */
    protected $SentMIMEMessage = '';

    /**
     * The message's Message-ID.
     *
     * @var string
     */
    public $MessageID = '';

    /**
     * The message's date.
     *
     * @var string
     */
    public $MessageDate = '';

    /**
     * The number of lines after which to split message body.
     * Set to 0 to not wrap.
     *
     * @var int
     */
    public $WordWrap = 0;

    /**
     * Which method to use to send mail.
     * Options: "mail", "sendmail", or "smtp".
     *
     * @var string
     */
    public $Mailer = 'mail';

    /**
     * The path to the sendmail program.
     *
     * @var string
     */
    public $Sendmail = '/usr/sbin/sendmail';

    /**
     * Whether to use shell-safe arguments for sendmail.
     *
     * @var bool
     *
     * @see PHPMailer::sendmailPassthru()
     */
    public $UseSendmailOptions = true;

    /**
     * The directory where plugins are stored.
     * Set this to '' to disable plugins, or add your own plugin directory.
     *
     * @var string
     *
     * @deprecated This is no longer used.
     */
    public $PluginDir = '';

    /**
     * The email address that a reading confirmation should be sent to.
     *
     * @var string
     */
    public $ConfirmReadingTo = '';

    /**
     * The hostname to use in Message-ID and Received headers
     * and as default HELO string.
     * If empty, the value returned by `gethostname()` is used
     * or `SERVER_NAME` if `gethostname()` fails.
     *
     * @var string
     */
    public $Hostname = '';

    /**
     * An ID to be used in the HELO/EHLO message.
     * If empty, `Hostname` is used.
     *
     * @var string
     */
    public $Helo = '';

    /**
     * SMTP server timeout in seconds.
     * Default is 300 seconds (5 minutes).
     *
     * @var int
     */
    public $Timeout = 300;

    /**
     * Enable verbose debug output.
     * Options:
     * * `self::DEBUG_OFF` (`0`) No debug output, default
     * * `self::DEBUG_CLIENT` (`1`) Client commands
     * * `self::DEBUG_SERVER` (`2`) Client commands and server responses
     * * `self::DEBUG_CONNECTION` (`3`) As DEBUG_SERVER plus connection status
     * * `self::DEBUG_LOWLEVEL` (`4`) Low-level data output, all messages.
     *
     * @var int
     */
    public $SMTPDebug = self::DEBUG_OFF;

    /**
     * How to handle debug output.
     * Options:
     * * `echo` Output plain-text as-is, appropriate for CLI
     * * `html` Output escaped, line-breaked HTML, appropriate for browser output
     * * `error_log` Output to error log
     * * A callable function that will be passed the output string and the debug level.
     *
     * @var string|callable
     */
    public $Debugoutput = 'echo';

    /**
     * Whether to keep SMTP connection open after each message.
     * If this is set to true, you must close the connection manually using smtpClose().
     *
     * @var bool
     */
    public $SMTPKeepAlive = false;

    /**
     * Whether to use SMTP authentication.
     * Uses the Username and Password properties.
     *
     * @var bool
     *
     * @see PHPMailer::$Username
     * @see PHPMailer::$Password
     */
    public $SMTPAuth = false;

    /**
     * Whether to use SMTP AUTO-TLS encryption.
     *
     * @var bool
     */
    public $SMTPAutoTLS = true;

    /**
     * An array of options for the underlying SMTP connection.
     * Set this before calling `send()` or `smtpConnect()`.
     * The supported keys and their defaults are:
     * * `ssl` - An array of options for the stream_socket_client() call. Default: `[]`.
     *
     * @var array
     *
     * @see https://www.php.net/manual/en/function.stream-socket-client.php
     */
    public $SMTPOptions = [];

    /**
     * The SMTPSecure option specified in the `send()` method, if any.
     * Used for asynchronous STARTTLS.
     *
     * @var string
     */
    protected $smtpSecure = '';

    /**
     * What to use for SMTP authentication.
     * Options: 'LOGIN' (default), 'PLAIN', 'NTLM', 'CRAM-MD5', 'XOAUTH2'.
     *
     * @var string
     */
    public $AuthType = '';

    /**
     * The realm for NTLM authentication.
     *
     * @var string
     */
    public $Realm = '';

    /**
     * The workstation for NTLM authentication.
     *
     * @var string
     */
    public $Workstation = '';

    /**
     * The NTLM domain for NTLM authentication.
     *
     * @var string
     */
    public $NTLMDomain = '';

    /**
     * The callback function for OAuth.
     *
     * @var callable
     */
    public $oauth;

    /**
     * Options for the SMTP connection that are passed to the `$handle` in `stream_socket_client()`.
     * This is a private property that is only set by `smtpConnect()`.
     * Default values are `[]`.
     *
     * @var array
     */
    private $smtpConnectionOptions = [];

    /**
     * The SMTP connection socket stream.
     *
     * @var resource
     */
    protected $smtp;

    /**
     * Hold the SMTP server response.
     *
     * @var string
     */
    protected $server_response;

    /**
     * The most recent SMTP server response code.
     *
     * @var int
     */
    protected $last_smtp_response_code;

    /**
     * The most recent SMTP server response message.
     *
     * @var string
     */
    protected $last_smtp_response;

    /**
     * The array of 'to' names.
     *
     * @var array
     */
    protected $to_name = [];

    /**
     * The array of 'to' addresses.
     *
     * @var array
     */
    protected $to = [];

    /**
     * The array of 'cc' names.
     *
     * @var array
     */
    protected $cc_name = [];

    /**
     * The array of 'cc' addresses.
     *
     * @var array
     */
    protected $cc = [];

    /**
     * The array of 'bcc' names.
     *
     * @var array
     */
    protected $bcc_name = [];

    /**
     * The array of 'bcc' addresses.
     *
     * @var array
     */
    protected $bcc = [];

    /**
     * The array of 'Reply-To' names.
     *
     * @var array
     */
    protected $ReplyTo_name = [];

    /**
     * The array of 'Reply-To' addresses.
     *
     * @var array
     */
    protected $ReplyTo = [];

    /**
     * An array of all kinds of addresses.
     * Includes all 'to', 'cc', 'bcc', and 'Reply-To' addresses.
     *
     * @var array
     */
    protected $all_recipients = [];

    /**
     * An array of names for all kinds of addresses.
     *
     * @var array
     */
    protected $all_recipients_names = [];

    /**
     * An array of attachments.
     *
     * @var array
     */
    protected $attachment = [];

    /**
     * An array of custom headers.
     *
     * @var array
     */
    protected $CustomHeader = [];

    /**
     * The array of body parts for a multipart-alternative message.
     *
     * @var array
     */
    protected $alternativeBody = [];

    /**
     * The message's boundary.
     *
     * @var string
     */
    protected $boundary = [];

    /**
     * The message's boundary for multipart-alternative messages.
     *
     * @var string
     */
    protected $alt_boundary = [];

    /**
     * The message's boundary for multipart-related messages.
     *
     * @var string
     */
    protected $related_boundary = [];

    /**
     * The number of boundaries.
     *
     * @var int
     */
    protected $boundary_count = 0;

    /**
     * The unique ID of the message.
     *
     * @var string
     */
    protected $uniqueid = '';

    /**
     * The list of embedded image CIDs.
     *
     * @var array
     */
    protected $cid = [];

    /**
     * The list of string attachments.
     *
     * @var array
     */
    protected $string_attachment = [];

    /**
     * The list of string-based embedded images.
     *
     * @var array
     */
    protected $string_emb_attachment = [];

    /**
     * The list of string-based attachments that are not multipart.
     *
     * @var array
     */
    protected $string_inline_attachment = [];

    /**
     * The languages for error messages.
     *
     * @var array
     */
    protected $language = [];

    /**
     * The default language for error messages.
     *
     * @var string
     */
    protected $error_lang = 'en';

    /**
     * The client's string to use for multipart boundaries.
     *
     * @var string
     */
    protected $client_id = '';

    /**
     * Whether to automatically create a plain-text body from the HTML body.
     *
     * @var bool
     */
    public $do_html_to_text = false;

    /**
     * The options for converting HTML to plain text.
     *
     * @var array
     */
    public $html_to_text_options = [];

    /**
     * Whether to allow sending messages with an empty body.
     *
     * @var bool
     */
    public $AllowEmpty = false;

    /**
     * The DKIM selector.
     *
     * @var string
     */
    public $DKIM_selector = '';

    /**
     * The DKIM Identity.
     * Usually the email address used as the source of the email.
     *
     * @var string
     */
    public $DKIM_identity = '';

    /**
     * The DKIM passphrase.
     * Used if your private key is encrypted.
     *
     * @var string
     */
    public $DKIM_passphrase = '';

    /**
     * The DKIM signing domain.
     *
     * @var string
     *
     * @example "example.com"
     */
    public $DKIM_domain = '';

    /**
     * The DKIM private key file path.
     *
     * @var string
     */
    public $DKIM_private = '';

    /**
     * The DKIM private key string.
     * If this is set, `DKIM_private` is ignored.
     *
     * @var string
     */
    public $DKIM_private_string = '';

    /**
     * The DKIM canonicalization method.
     *
     * @var string
     */
    public $DKIM_canonical = 'relaxed/simple';

    /**
     * The DKIM hash algorithm.
     *
     * @var string
     */
    public $DKIM_hash = 'sha256';

    /**
     * The DKIM public key.
     *
     * @var string
     */
    public $DKIM_public = '';

    /**
     * The DKIM signature.
     *
     * @var string
     */
    public $DKIM_signature = '';

    /**
     * The X-Mailer header string.
     * If empty, generated using the current version.
     *
     * @var string
     */
    public $XMailer = '';

    /**
     * The processing status of the message.
     *
     * @var int
     */
    protected $Status = 0;

    /**
     * The number of messages to send per SMTP connection.
     *
     * @var int
     */
    public $SMTPConnectCount = 0;

    /**
     * The number of connections to try before failing.
     *
     * @var int
     */
    public $SMTPConnectRetries = 3;

    /**
     * The delay between connection attempts in seconds.
     *
     * @var int
     */
    public $SMTPConnectDelay = 5;

    /**
     * A callable function for handling events.
     *
     * @var callable
     */
    public $action_function;

    /**
     * The optional MIME string to use for the X-Mailer header.
     *
     * @var string
     */
    public $XMailerMIME = '';

    /**
     * The options for the `mail()` function.
     *
     * @var string
     */
    public $mail_options = '';

    /**
     * The temporary file path for the mail.
     *
     * @var string
     */
    public $temp_file_path = '';

    /**
     * The path to the language files.
     *
     * @var string
     */
    public $language_path = '';

    /**
     * Whether to use exceptions for errors.
     *
     * @var bool
     */
    public $exceptions = false;

    /**
     * The error count.
     *
     * @var int
     */
    public $error_count = 0;

    /**
     * The list of sign certificates.
     *
     * @var array
     */
    public $sign_cert_file = '';

    /**
     * The list of sign key files.
     *
     * @var array
     */
    public $sign_key_file = '';

    /**
     * The list of sign key passwords.
     *
     * @var array
     */
    public $sign_key_pass = '';

    /**
     * The list of extra certificates.
     *
     * @var array
     */
    public $sign_extracerts_file = '';

    /**
     * Whether to send messages with a single To address.
     *
     * @var bool
     */
    public $SingleTo = false;

    /**
     * The array of single To addresses.
     *
     * @var array
     */
    public $SingleToArray = [];

    /**
     * Whether to perform DNS lookups on hostnames.
     *
     * @var bool
     */
    public $do_verp = false;

    /**
     * The callback for customizing DNS lookups.
     *
     * @var callable
     */
    public $dns_lookup_function;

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
     * The character set for ISO-8859-1.
     */
    public const CHARSET_ISO8859_1 = 'iso-8859-1';

    /**
     * The character set for UTF-8.
     */
    public const CHARSET_UTF8 = 'utf-8';

    /**
     * The content type for text/plain.
     */
    public const CONTENT_TYPE_TEXT_PLAIN = 'text/plain';

    /**
     * The content type for text/html.
     */
    public const CONTENT_TYPE_TEXT_HTML = 'text/html';

    /**
     * The content type for multipart/alternative.
     */
    public const CONTENT_TYPE_MULTIPART_ALTERNATIVE = 'multipart/alternative';

    /**
     * The content type for multipart/related.
     */
    public const CONTENT_TYPE_MULTIPART_RELATED = 'multipart/related';

    /**
     * The content type for multipart/mixed.
     */
    public const CONTENT_TYPE_MULTIPART_MIXED = 'multipart/mixed';

    /**
     * The message type for an iCal message.
     */
    public const MESSAGE_TYPE_ICAL = 'ical';

    /**
     * The character for a line break.
     *
     * @var string
     */
    public const LE = "\n";

    /**
     * The maximum line length.
     *
     * @var int
     */
    public const MAX_LINE_LENGTH = 998;

    /**
     * The ID of the client.
     *
     * @var string
     */
    private const CLIENT_ID = 'phpmailer';

    /**
     * The array of protected header fields.
     *
     * @var array
     */
    protected static $protected_headers = [
        'Date',
        'From',
        'Sender',
        'Reply-To',
        'To',
        'Cc',
        'Bcc',
        'Subject',
        'Message-ID',
        'List-Unsubscribe',
    ];

    /**
     * The array of DOM attributes to check for images.
     *
     * @var array
     */
    protected static $image_host_attributes = [
        'src',
        'href',
        'lowsrc',
        'background',
    ];

    /**
     * Constructor.
     *
     * @param bool $exceptions Should we throw external exceptions?
     */
    public function __construct($exceptions = null)
    {
        if (null !== $exceptions) {
            $this->exceptions = (bool) $exceptions;
        }
        $this->language_path = dirname(__FILE__) . '/language/';
        $this->client_id = self::generateId();
    }

    /**
     * Destructor.
     */
    public function __destruct()
    {
        $this->smtpClose();
    }

    /**
     * Call mail() in a safe_mode-aware fashion.
     * Also, unless `UseSendmailOptions` is set to `false`, replace
     * the `From` address with the `Sender` address which is safer in mail().
     *
     * @param string $to
     * @param string $subject
     * @param string $body
     * @param string $header
     * @param string $params
     *
     * @return bool
     */
    private function mailPassthru($to, $subject, $body, $header, $params)
    {
        //Check for sendmail in safe_mode.
        //Can't use ini_get() as it is disabled in safe_mode.
        if (strpos(ini_get('disable_functions'), 'mail') !== false) {
            $this->SetError($this->Lang('function_disabled'));

            return false;
        }

        if ($this->UseSendmailOptions === false || empty($this->Sender)) {
            $mail = @mail($to, $subject, $body, $header, $params);
        } else {
            //See https://www.php.net/manual/en/function.mail.php
            $mail = @mail($to, $subject, $body, $header, $params . ' -f' . $this->Sender);
        }

        return $mail;
    }

    /**
     * A static method to check if a string contains Unicode characters.
     *
     * @param string $str
     *
     * @return bool
     */
    public static function isUnicode($str)
    {
        return strpos($str, '=?') !== false;
    }

    /**
     * Set the language for error messages.
     *
     * @param string $langcode ISO 639-1 2-letter language code (e.g. "fr")
     * @param string $lang_path Path to the language file directory, with trailing separator (slash)
     *
     * @return bool
     */
    public function setLanguage($langcode = 'en', $lang_path = '')
    {
        //Define full language file path
        if (empty($lang_path)) {
            //Use default path
            $lang_path = $this->language_path;
        }
        //If we don't have a code, use the default language
        if (empty($langcode) || $langcode === 'en') {
            $this->error_lang = 'en';
        } else {
            $this->error_lang = strtolower($langcode);
        }

        if (!file_exists($lang_path . 'phpmailer.lang-' . $this->error_lang . '.php')) {
            $this->SetError('Could not load language: ' . $this->error_lang);

            return false;
        }

        //clear existing language definition
        $this->language = [];
        include $lang_path . 'phpmailer.lang-' . $this->error_lang . '.php';
        $this->language = $PHPMAILER_LANG;

        return true;
    }

    /**
     * Get the array of strings for the current language.
     *
     * @return array
     */
    public function getTranslations()
    {
        if (empty($this->language)) {
            $this->setLanguage(); //Load the default language
        }

        return $this->language;
    }

    /**
     * Add a "To" address.
     *
     * @param string $address The email address to send to
     * @param string $name
     *
     * @return bool
     */
    public function addAddress($address, $name = '')
    {
        return $this->addAnAddress('to', $address, $name);
    }

    /**
     * Add a "CC" address.
     *
     * @param string $address The email address to send to
     * @param string $name
     *
     * @return bool
     */
    public function addCC($address, $name = '')
    {
        return $this->addAnAddress('cc', $address, $name);
    }

    /**
     * Add a "BCC" address.
     *
     * @param string $address The email address to send to
     * @param string $name
     *
     * @return bool
     */
    public function addBCC($address, $name = '')
    {
        return $this->addAnAddress('bcc', $address, $name);
    }

    /**
     * Add a "Reply-To" address.
     *
     * @param string $address The email address to reply to
     * @param string $name
     *
     * @return bool
     */
    public function addReplyTo($address, $name = '')
    {
        return $this->addAnAddress('Reply-To', $address, $name);
    }

    /**
     * Add an address to one of the recipient arrays.
     *
     * @param string $kind    One of 'to', 'cc', 'bcc', 'Reply-To'
     * @param string $address The email address to send to
     * @param string $name
     *
     * @throws Exception
     *
     * @return bool
     */
    protected function addAnAddress($kind, $address, $name = '')
    {
        if (!in_array($kind, ['to', 'cc', 'bcc', 'Reply-To'])) {
            $this->SetError($this->Lang('Invalid recipient kind: ') . $kind);

            return false;
        }
        if (!static::validateAddress($address)) {
            $this->SetError($this->Lang('invalid_address') . ' ' . htmlspecialchars($address, ENT_HTML401));
            if ($this->exceptions) {
                throw new Exception($this->Lang('invalid_address') . ' ' . $address);
            }

            return false;
        }
        if ($kind !== 'Reply-To') {
            if (!array_key_exists(strtolower($address), $this->all_recipients)) {
                $this->{$kind}[] = $address;
                $this->{$kind . '_name'}[strtolower($address)] = $name;
                $this->all_recipients[strtolower($address)] = true;
                $this->all_recipients_names[strtolower($address)] = $name;
            }
        } else {
            if (!array_key_exists(strtolower($address), $this->ReplyTo)) {
                $this->ReplyTo[strtolower($address)] = $name;
            }
        }

        return true;
    }

    /**
     * Parse and validate a string containing one or more RFC822-style comma-separated addresses.
     *
     * @param string $addrstr The address string
     * @param bool   $use_name
     *
     * @return array
     *
     * @see    static::parseAddresses()
     *
     * @deprecated
     */
    public static function parse_address($addrstr, $use_name = true)
    {
        $parsed = static::parseAddresses($addrstr);
        if ($use_name) {
            return $parsed;
        }

        return $parsed[0];
    }

    /**
     * Parse and validate a string containing one or more RFC822-style comma-separated addresses.
     *
     * @param string $addrstr The address string
     *
     * @return array
     *
     * @see https://www.testingmcafeesites.com/rfc/rfc822.html
     */
    public static function parseAddresses($addrstr)
    {
        $addresses = [];
        $addrstr = trim($addrstr);
        if (empty($addrstr)) {
            return $addresses;
        }
        //The regex is an adaptation of the grammar in RFC822
        $pattern = '/([*\w\s<>.()+-]*)<([^>]*)>/';
        if (preg_match($pattern, $addrstr, $matches)) {
            $name = trim($matches[1]);
            $email = trim($matches[2]);
            if (static::validateAddress($email)) {
                $addresses[] = [
                    'name' => $name,
                    'address' => $email,
                ];
            }
        } else {
            //No angle-addr, look for a simple address
            $parts = explode(',', $addrstr);
            foreach ($parts as $part) {
                $part = trim($part);
                if (static::validateAddress($part)) {
                    $addresses[] = [
                        'name' => '',
                        'address' => $part,
                    ];
                }
            }
        }

        return $addresses;
    }

    /**
     * Set the From and FromName properties.
     *
     * @param string $address
     * @param string $name
     * @param bool   $auto    Whether to also set the Sender address, defaults to true
     *
     * @throws Exception
     *
     * @return bool
     */
    public function setFrom($address, $name = '', $auto = true)
    {
        $address = trim($address);
        $name = trim(preg_replace('/[\r\n]+/', '', $name)); //Strip breaks and trim
        if (!static::validateAddress($address)) {
            $this->SetError($this->Lang('invalid_address') . ' ' . htmlspecialchars($address, ENT_HTML401));
            if ($this->exceptions) {
                throw new Exception($this->Lang('invalid_address') . ' ' . $address);
            }

            return false;
        }
        $this->From = $address;
        $this->FromName = $name;
        if ($auto) {
            if (empty($this->Sender)) {
                $this->Sender = $address;
            }
        }

        return true;
    }

    /**
     * Return the Message-ID header for the current message.
     * If not specified, a new one will be generated.
     *
     * @throws Exception
     *
     * @return string
     */
    public function getMessageID()
    {
        if (empty($this->MessageID)) {
            $this->MessageID = sprintf(
                '<%s.%s@%s>',
                $this->uniqueid,
                gmdate('YmdHis'),
                $this->serverHostname()
            );
        }

        return $this->MessageID;
    }

    /**
     * Check that a string looks like an email address.
     *
     * @param string $address The email address to check
     * @param mixed  $patternselect A selector for the validation pattern to use.
     *                              Can be one of:
     *                              * `auto` Pick best pattern automatically;
     *                              * `pcre8` Use the squiloople.com pattern, requires PCRE > 8.0, PHP >= 5.3.2, default;
     *                              * `pcre` Use old PCRE implementation;
     *                              * `html5` Use the pattern given by the HTML5 spec for `<input type="email">`, requires PCRE > 8.0;
     *                              * `php` Use PHP's built-in `filter_var` function.
     *
     * @return bool
     */
    public static function validateAddress($address, $patternselect = 'auto')
    {
        if (empty($address)) {
            return false;
        }
        //Reject line breaks in addresses; it's a major potential security issue
        if (strpos($address, "\n") !== false || strpos($address, "\r") !== false) {
            return false;
        }
        if (!$patternselect || $patternselect === 'auto') {
            //Check this constant first so it works when extension_loaded() is disabled by safe mode
            //Constant was added in PHP 5.2.4
            if (defined('PCRE_VERSION')) {
                //This pattern is designed to accept international characters given the PCRE_UTF8 modifier
                if (version_compare(PCRE_VERSION, '8.0.3') >= 0) {
                    $patternselect = 'pcre8';
                } else {
                    $patternselect = 'pcre';
                }
            } else {
                //Fall back to best option for older PHP
                $patternselect = 'php';
            }
        }
        switch ($patternselect) {
            case 'pcre8':
                /*
                 * A more complex and more permissive regex than filter_var()
                 * found on https://squiloople.com/2009/12/20/email-address-validation/
                 * This pattern matches tricky addresses like "quoted-local-part"@domain.com,
                 * and unicode characters in local-part and domain names.
                 * It is not a complete RFC5322 validator, but it will handle most real-world addresses.
                 * It is US-ASCII-only, so you must run it with the PCRE_UTF8 modifier to make it Unicode-aware.
                 */
                return (bool) preg_match(
                    '/^(?!(?>(?1)\"(?>\\\x5C -~]|[^\"])\"(?1)){255,})(?!(?>(?1)\"(?>\\\x5C -~]|[^\"])\"(?1)){65,}@)/' . 
                    '((?>(?>(?>((?>(?>\x0D\x0A)?[\t ])+|(?>(?[	 ]*\x0D\x0A)?)[	 ]+)?)(\((?>(?2)' . 
                    '(?>(?[\]x01-\x08\x0B\x0C\x0E-\'*-\x5B\x5D-\x7F]|\\\x00-\x7F])|(?2))\))+(?2))|(?2))?)' . 
                    '([!#-\'*+\/-9=?^-~-]+|\"(?>(?2)(?>(?[\]x01-\x08\x0B\x0C\x0E-!#-\[\]-\x7F]|\\\x00-\x7F]))' . 
                    '*?(?2)\" )(?>(?1)\.(?1)(?4))*(?1)@(?!(?1)[a-z0-9-]{64,})(?1)(?>( [a-z0-9](?>( [a-z0-9-]*' . 
                    '[a-z0-9])?)(?>(?1)\.(?!(?1)[a-z0-9-]{64,})(?1)(?5)){0,126}|[\x5B](?>(?>(? [a-f0-9]{1,4})(?>(:(?6)){7}|(?!(?:.*[a-f0-9][:\\]){8,})((?6)(?>(:(?6)){0,6})?::(?7)?))|'. 
                    '(?>(? [a-f0-9]{1,4})(?>(:(?8)){5}|(?!(?:.*[a-f0-9]:){6,})(?8)?::(?>(?((?8)'. 
                    '(?>(:(?8)){0,4}))?)))(?9)\]|[\[](?:(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.){3}'. 
                    '(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\])(?1)$/isD', $address
                );
            case 'pcre':
                //An older and simpler regex that doesn't need PCRE8
                return (bool) preg_match(
                    '/^(?!(?>"?(?>\\\x5C -~]|[^\"])\"(?1)){255,})(?!(?>"?(?>\\\x5C -~]|[^\"])\"(?1)){65,}@)/' . 
                    '((?>(?>(?>((?>(?>\x0D\x0A)?[\t ])+|(?>(?[\t ]*\x0D\x0A)?)[	 ]+)?)(\((?>(?2)' . 
                    '(?>[\x01-\x08\x0B\x0C\x0E-\x27\x2A-\x5B\x5D-\x7F]|\\\x00-\x7F])|(?2))\))+(?2))|(?2))?)' . 
                    '([!#-\x27*+\/-9=?\x5E-\x7E-]+|\"(?>(?2)(?>(?[\]x01-\x08\x0B\x0C\x0E-!#-\[\]-\x7F]|\\\x00-\x7F]))' . 
                    '*?(?2)\" )(?>(?1)\.(?1)(?4))*(?1)@(?!(?1)[a-z0-9-]{64,})(?1)(?>( [a-z0-9](?>( [a-z0-9-]*' . 
                    '[a-z0-9])?)(?>(?1)\.(?!(?1)[a-z0-9-]{64,})(?1)(?5)){0,126}|[\x5B](?>(?>(? [a-f0-9]{1,4})(?>(:(?6)){7}|(?!(?:.*[a-f0-9][:\\]){8,})((?6)(?>(:(?6)){0,6})?::(?7)?))|'. 
                    '(?>(? [a-f0-9]{1,4})(?>(:(?8)){5}|(?!(?:.*[a-f0-9]:){6,})(?8)?::(?>(?((?8)' . 
                    '(?>(:(?8)){0,4}))?)))(?9)\]|[\[](?:(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.){3}'. 
                    '(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\])(?1)$/isD', $address
                );
            case 'html5':
                /*
                 * This is the pattern used by the HTML5 spec for validation of 'email' type inputs.
                 * @see https://html.spec.whatwg.org/multipage/forms.html#valid-e-mail-address
                 * This pattern is provided for information; it is not actually used for validation in PHPMailer.
                 */
                return (bool) preg_match(
                    '/^[a-zA-Z0-9.!#$%&\'*+\/=?^_`{|}~-]+@[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])' . 
                    '?(?:\.[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)*$/sD',
                    $address
                );
            case 'php':
            default:
                return (bool) filter_var($address, FILTER_VALIDATE_EMAIL);
        }
    }

    /**
     * Set the subject of the message.
     *
     * @param string $subject
     */
    public function setSubject($subject)
    {
        $this->Subject = $subject;
    }

    /**
     * Set the body of the message.
     * This can be either HTML or plain text.
     *
     * @param string $body
     */
    public function setBody($body)
    {
        $this->Body = $body;
    }

    /**
     * Set the plain-text body of the message.
     *
     * @param string $altBody
     */
    public function setAltBody($altBody)
    {
        $this->AltBody = $altBody;
    }

    /**
     * Get the body of the message.
     *
     * @return string
     */
    public function getBody()
    {
        return $this->Body;
    }

    /**
     * Get the plain-text body of the message.
     *
     * @return string
     */
    public function getAltBody()
    {
        return $this->AltBody;
    }

    /**
     * Create a message and assign boundaries.
     *
     * @throws Exception
     */
    public function createHeader()
    {
        $result = '';
        $this->MIMEHeader = '';
        $this->MIMEBody = '';
        $this->SentMIMEMessage = '';

        //Create unique IDs and boundaries
        $this->uniqueid = $this->generateId();
        $this->boundary_count = 0;
        $this->boundary[1] = 'b1_' . $this->uniqueid;
        $this->boundary[2] = 'b2_' . $this->uniqueid;
        $this->alt_boundary = 'alt_' . $this->uniqueid;
        $this->related_boundary = 'rel_' . $this->uniqueid;
        if ($this->html_to_text) {
            $this->AltBody = $this->html2text($this->Body);
        }

        if ($this->Mailer === 'mail') {
            //For mail(), all headers are added to a single string
            $result .= $this->headerLine('Date', empty($this->MessageDate) ? self::rfcDate() : $this->MessageDate);
            if (!empty($this->Sender)) {
                $result .= $this->headerLine('Return-Path', '<' . trim($this->Sender) . '>');
            }
            $result .= $this->headerLine('From', $this->addrFormat($this->From, $this->FromName));
            $result .= $this->addrAppend('To', $this->to, $this->to_name);
            $result .= $this->addrAppend('Cc', $this->cc, $this->cc_name);
            $result .= $this->addrAppend('Bcc', $this->bcc, $this->bcc_name);
            $result .= $this->addrAppend('Reply-To', $this->ReplyTo);

            //The Subject is not encoded as a header, but in send()
        }

        //Add custom headers
        foreach ($this->CustomHeader as $header) {
            $result .= $this->headerLine(
                trim($header[0]),
                $this->encodeHeader(trim($header[1]))
            );
        }
        if (!$this->sign_key_file) {
            $result .= $this->headerLine('Message-ID', $this->getMessageID());
            if ($this->XMailer === '') {
                $result .= $this->headerLine(
                    'X-Mailer',
                    'PHPMailer ' . self::VERSION . ' (https://github.com/PHPMailer/PHPMailer)'
                );
            } elseif ($this->XMailer) {
                $result .= $this->headerLine('X-Mailer', $this->XMailer);
            }

            if ($this->Priority !== null) {
                $result .= $this->headerLine('X-Priority', $this->Priority);
            }
        }
        $result .= $this->headerLine('MIME-Version', '1.0');

        $this->MIMEHeader = $result;

        return $result;
    }

    /**
     * Create the message body.
     *
     * @return string
     *
     * @throws Exception
     */
    public function createBody()
    {
        $body = '';
        if ($this->alternativeBody) {
            $body .= $this->getBoundary($this->alt_boundary, '', 'text/plain', '');
            foreach ($this->alternativeBody as $part) {
                $body .= $this->headerLine('Content-Type', $part['content_type']);
                $body .= $this->headerLine('Content-Transfer-Encoding', $part['encoding']);
                $body .= static::LE;
                $body .= $part['body'];
                $body .= static::LE;
            }
            $body .= $this->getBoundary($this->alt_boundary, '--', '', '');
        }

        if ($this->do_html_to_text && !empty($this->Body)) {
            $this->AltBody = $this->html2text($this->Body, $this->html_to_text_options);
        }

        if (empty($this->AltBody)) {
            $this->AltBody = 'To view this email message, open it in a program that supports HTML describe email.' . static::LE . static::LE;
        }

        $body = $this->getBoundary(
            $this->boundary[1],
            '',
            self::CONTENT_TYPE_MULTIPART_ALTERNATIVE,
            'boundary="' . $this->alt_boundary . '"'
        );

        $body .= $this->headerLine('Content-Type', self::CONTENT_TYPE_TEXT_PLAIN);
        $body .= $this->headerLine('Content-Transfer-Encoding', $this->Encoding);
        $body .= static::LE;
        $body .= $this->encodeString($this->AltBody, $this->Encoding);
        $body .= static::LE . static::LE;

        $body .= $this->getBoundary($this->alt_boundary, '', '', '');

        $body .= $this->headerLine('Content-Type', self::CONTENT_TYPE_TEXT_HTML);
        $body .= $this->headerLine('Content-Transfer-Encoding', $this->Encoding);
        $body .= static::LE;
        $body .= $this->encodeString($this->Body, $this->Encoding);
        $body .= static::LE . static::LE;

        $body .= $this->getBoundary($this->alt_boundary, '--', '', '');

        if (!empty($this->Ical)) {
            $body .= $this->getBoundary(
                $this->boundary[1],
                '',
                'text/calendar; method=REQUEST',
                'name="meeting.ics"'
            );
            $body .= $this->headerLine('Content-Transfer-Encoding', '8bit');
            $body .= static::LE;
            $body .= $this->Ical;
            $body .= static::LE . static::LE;
        }

        if (count($this->attachment) > 0) {
            $body .= $this->attachAll($this->boundary[1], $this->boundary[2]);
        }

        $this->MIMEBody = $body;

        return $body;
    }

    /**
     * Get the message MIME boundary string.
     *
     * @param string $boundary
     * @param string $prefix
     * @param string $contentType
     * @param string $extra
     *
     * @return string
     */
    protected function getBoundary($boundary, $prefix, $contentType, $extra)
    {
        $result = '';
        if (empty($contentType)) {
            $contentType = 'text/plain';
        }
        $result .= '--' . $boundary . static::LE;
        $result .= 'Content-Type: ' . $contentType;
        if ($extra) {
            $result .= '; ' . $extra;
        }
        $result .= static::LE . static::LE;

        return $result;
    }

    /**
     * Returns the whole MIME message.
     *
     * @return string
     */
    public function getSentMIMEMessage()
    {
        return $this->SentMIMEMessage;
    }

    /**
     * Assemble the message for sending.
     *
     * @return string
     *
     * @throws Exception
     */
    public function preSend()
    {
        if ('mail' === $this->Mailer) {
            if (!$this->createHeader()) {
                return false;
            }
            if (!$this->createBody()) {
                return false;
            }
            $this->SentMIMEMessage = $this->MIMEHeader . $this->MIMEBody;

            return true;
        }

        $header = $this->createHeader();
        $body = $this->createBody();

        if (empty($header) || empty($body)) {
            return false;
        }

        $this->MIMEHeader = $header;
        $this->MIMEBody = $body;

        //To be honest, this is a horrible hack, but it is the only way to add the
        //From: header for Sendmail and qmail and other MTAs that do not
        //properly handle the -f argument.
        if ('sendmail' === $this->Mailer || 'qmail' === $this->Mailer) {
            $header = 'From: ' . $this->From . static::LE . $header;
        }

        $this->SentMIMEMessage = $header . $body;

        return true;
    }

    /**
     * Send the message.
     *
     * @return bool
     *
     * @throws Exception
     */
    public function postSend()
    {
        try {
            //Choose the mailer and send through it
            switch ($this->Mailer) {
                case 'sendmail':
                case 'qmail':
                    return $this->sendmailSend($this->MIMEHeader, $this->MIMEBody);
                case 'smtp':
                    return $this->smtpSend($this->MIMEHeader, $this->MIMEBody);
                case 'mail':
                    return $this->mailSend($this->MIMEHeader, $this->MIMEBody);
                default:
                    $sendAction = $this->Mailer . 'Send';
                    if (method_exists($this, $sendAction)) {
                        return $this->$sendAction($this->MIMEHeader, $this->MIMEBody);
                    }

                    return $this->mailSend($this->MIMEHeader, $this->MIMEBody);
            }
        } catch (Exception $e) {
            $this->SetError($e->getMessage());
            if ($this->exceptions) {
                throw $e;
            }
        }

        return false;
    }

    /**
     * Send mail using the `sendmail` command.
     *
     * @param string $header The message headers
     * @param string $body   The message body
     *
     * @see   PHPMailer::$Sendmail
     *
     * @return bool
     *
     * @throws Exception
     */
    protected function sendmailSend($header, $body)
    {
        if (empty($this->Sender)) {
            $sendmail_from = '';
        } else {
            $sendmail_from = '-f' . $this->Sender;
        }

        if ($this->SingleTo) {
            foreach ($this->SingleToArray as $to) {
                $this->mail_options = $sendmail_from;
                if (!$this->sendmailPassthru($to, $this->Subject, $body, $header)) {
                    return false;
                }
            }
        } else {
            $this->mail_options = $sendmail_from;
            if (!$this->sendmailPassthru($this->addrFormat($this->to, $this->to_name), $this->Subject, $body, $header)) {
                return false;
            }
        }

        return true;
    }

    /**
     * A wrapper for `passthru` that uses shell-safe arguments.
     *
     * @param string $to
     * @param string $subject
     * @param string $body
     * @param string $header
     *
     * @return bool
     *
     * @throws Exception
     */
    protected function sendmailPassthru($to, $subject, $body, $header)
    {
        //@codingStandardsIgnoreStart
        $sendmail = @popen($this->Sendmail . ' ' . $this->mail_options, 'w');
        //@codingStandardsIgnoreEnd
        if (!$sendmail) {
            $this->SetError($this->Lang('execute') . $this->Sendmail);
            if ($this->exceptions) {
                throw new Exception($this->Lang('execute') . $this->Sendmail);
            }

            return false;
        }
        fwrite($sendmail, 'To: ' . $to . static::LE);
        fwrite($sendmail, 'Subject: ' . $this->encodeHeader($this->Subject) . static::LE);
        fwrite($sendmail, $header);
        fwrite($sendmail, $body);
        $result = pclose($sendmail);
        if ($result !== 0) {
            $this->SetError($this->Lang('execute') . $this->Sendmail);
            if ($this->exceptions) {
                throw new Exception($this->Lang('execute') . $this->Sendmail);
            }

            return false;
        }

        return true;
    }

    /**
     * Send mail using the PHP `mail()` function.
     *
     * @param string $header The message headers
     * @param string $body   The message body
     *
     * @see   http://www.php.net/manual/en/function.mail.php
     *
     * @return bool
     *
     * @throws Exception
     */
    protected function mailSend($header, $body)
    {
        $toArr = [];
        foreach ($this->to as $toaddr) {
            $toArr[] = $this->addrFormat($toaddr[0], $toaddr[1]);
        }
        $to = implode(', ', $toArr);

        if (empty($this->Sender)) {
            $params = ' ';
        } else {
            $params = sprintf('-f%s', $this->Sender);
        }
        if ($this->SingleTo && count($toArr) > 1) {
            foreach ($toArr as $to) {
                $mail = $this->mailPassthru($to, $this->encodeHeader($this->Subject), $body, $header, $params);
            }
        } else {
            $mail = $this->mailPassthru($to, $this->encodeHeader($this->Subject), $body, $header, $params);
        }
        if (!$mail) {
            $this->SetError($this->Lang('instantiate'));
            if ($this->exceptions) {
                throw new Exception($this->Lang('instantiate'));
            }

            return false;
        }

        return true;
    }

    /**
     * Get an SMTP connection.
     *
     * @param array $options
     *
     * @return resource
     *
     * @throws Exception
     */
    public function getSMTPInstance($options = [])
    {
        if (!is_object($this->smtp)) {
            $this->smtp = new SMTP(
                array_merge($this->smtpConnectionOptions, $options)
            );
        }

        return $this->smtp;
    }

    /**
     * Send mail via SMTP.
     * Returns false if there is a bad word in the message.
     *
     * @param string $header The message headers
     * @param string $body   The message body
     *
     * @return bool
     *
     * @throws Exception
     */
    protected function smtpSend($header, $body)
    {
        $bad_words = [
            'to:',
            'cc:',
            'bcc:',
            'content-type:',
            'mime-version:',
            'multipart-mixed:',
            'content-transfer-encoding:',
        ];
        $bad_words_pat = [];
        foreach ($bad_words as $bad_word) {
            $bad_words_pat[] = '/^' . $bad_word . '/i';
        }
        if (preg_replace($bad_words_pat, '', $header) !== $header) {
            $this->SetError($this->Lang('header_injection'));

            return false;
        }
        if (preg_replace($bad_words_pat, '', $body) !== $body) {
            $this->SetError($this->Lang('header_injection'));

            return false;
        }

        if (!$this->smtpConnect()) {
            return false;
        }

        $smtp_from = ($this->Sender === '') ? $this->From : $this->Sender;
        if (!$this->smtp->mail($smtp_from)) {
            $this->SetError($this->Lang('from_failed') . $smtp_from . ' : ' . implode(',', $this->smtp->getError()));
            $this->smtp->reset();

            return false;
        }

        //Add recipients
        $recipient_count = 0;
        foreach (['to', 'cc', 'bcc'] as $kind) {
            foreach ($this->{$kind} as $addr) {
                if ($this->smtp->recipient($addr)) {
                    ++$recipient_count;
                }
            }
        }

        if ($recipient_count === 0) {
            $this->SetError($this->Lang('no_recipients'));
            $this->smtp->reset();

            return false;
        }

        if (!$this->smtp->data($header . $body)) {
            $this->SetError($this->Lang('data_not_accepted'));
            $this->smtp->reset();

            return false;
        }
        if ($this->SMTPKeepAlive) {
            $this->smtp->reset();
        } else {
            $this->smtp->quit();
            $this->smtp->close();
        }

        return true;
    }

    /**
     * Initiate a connection to an SMTP server.
     * Returns `true` if connect succeeded or already connected, `false` if an error occurred.
     *
     * @param array $options An array of options compatible with stream_socket_client()
     *
     * @return bool
     *
     * @throws Exception
     */
    public function smtpConnect($options = null)
    {
        if (null === $this->smtp) {
            $this->smtp = $this->getSMTPInstance($options);
        }

        //If no connection yet
        if (!$this->smtp->connected()) {
            $this->smtpConnectionOptions = $options;
            $hosts = explode(';', $this->Host);
            $lastexception = null;

            foreach ($hosts as $hostinfo) {
                $hostinfo = trim($hostinfo);
                if (empty($hostinfo)) {
                    continue;
                }
                $host = $hostinfo;
                $port = $this->Port;
                $tlen = strlen($hostinfo);
                if (substr($hostinfo, 0, 1) === '[') {
                    //IPv6 literal address
                    $bracket_pos = strpos($hostinfo, ']');
                    if ($bracket_pos !== false) {
                        $host = substr($hostinfo, 1, $bracket_pos - 1);
                        $port_part = substr($hostinfo, $bracket_pos + 1);
                        if (strlen($port_part) > 1 && substr($port_part, 0, 1) === ':') {
                            $port = (int) substr($port_part, 1);
                        }
                    }
                } else {
                    $colon_pos = strpos($hostinfo, ':');
                    if ($colon_pos !== false) {
                        $host = substr($hostinfo, 0, $colon_pos);
                        $port = (int) substr($hostinfo, $colon_pos + 1);
                    }
                }

                if ($this->smtp->connect($host, $port, $this->Timeout, $this->smtpConnectionOptions)) {
                    try {
                        //After the initial connection, send the HELO/EHLO command
                        $this->smtp->hello($this->Helo);
                        //Automatically enable TLS encryption if:
                        //1. It's not disabled
                        //2. The server supports STARTTLS
                        //3. It's not already using a secure connection
                        if ($this->SMTPAutoTLS &&
                            $this->smtp->getServerExt('STARTTLS') &&
                            strcasecmp($this->SMTPSecure, 'tls') !== 0
                        ) {
                            $this->smtp->startTLS();
                            //Re-send HELO after starting TLS
                            $this->smtp->hello($this->Helo);
                        }
                        if ($this->SMTPAuth) {
                            $this->smtp->authenticate(
                                $this->Username,
                                $this->Password,
                                $this->AuthType,
                                $this->Realm,
                                $this->Workstation,
                                $this->NTLMDomain,
                                $this->oauth
                            );
                        }
                        if ($this->getVerp()) {
                            $this->smtp->setVerp($this->do_verp);
                        }

                        return true;
                    } catch (Exception $e) {
                        $lastexception = $e;
                        $this->SetError($e->getMessage());
                        //Important to reset the connection to ensure it's not reused
                        $this->smtp->reset();
                        //Continue to the next host
                        continue;
                    }
                }
            }

            //Could not connect to any host
            $this->SetError($this->Lang('smtp_connect_failed'));
            if ($this->exceptions && null !== $lastexception) {
                throw $lastexception;
            }

            return false;
        }

        return true;
    }

    /**
     * Close the active SMTP connection.
     */
    public function smtpClose()
    {
        if ($this->smtp !== null) {
            if ($this->smtp->connected()) {
                $this->smtp->quit();
                $this->smtp->close();
            }
        }
    }

    /**
     * Set the message type.
     * PHPMailer only supports some preset message types, not arbitrary MIME structures.
     *
     * @param string $type
     *
     * @return bool
     */
    public function setMessageType($type = 'plain')
    {
        $this->ContentType = 'text/' . strtolower($type);

        return in_array($this->ContentType, [self::CONTENT_TYPE_TEXT_PLAIN, self::CONTENT_TYPE_TEXT_HTML]);
    }

    /**
     * Add a generic attachment from a path on the filesystem.
     *
     * @param string $path        Path to the attachment
     * @param string $name        Overrides the attachment name
     * @param string $encoding    File encoding (see $Encoding)
     * @param string $type        File extension (MIME type)
     *                            For example 'application/pdf'
     * @param string $disposition Disposition to use
     *
     * @return bool
     *
     * @throws Exception
     */
    public function addAttachment($path, $name = '', $encoding = 'base64', $type = '', $disposition = 'attachment')
    {
        if (!@is_file($path)) {
            $this->SetError($this->Lang('file_access') . $path);
            if ($this->exceptions) {
                throw new Exception($this->Lang('file_access') . $path);
            }

            return false;
        }

        if ($name === '') {
            $name = basename($path);
        }

        if ($type === '') {
            $type = static::filenameToType($path);
        }

        $this->attachment[] = [
            'path' => $path,
            'name' => $name,
            'encoding' => $encoding,
            'type' => $type,
            'disposition' => $disposition,
        ];

        return true;
    }

    /**
     * Get the array of attachments.
     *
     * @return array
     */
    public function getAttachments()
    {
        return $this->attachment;
    }

    /**
     * Add a string or binary attachment (non-filesystem).
     * This method can be used to attach ascii or binary data,
     * such as a BLOB record from a database.
     *
     * @param string $string      String attachment data
     * @param string $filename    Name of the attachment
     * @param string $encoding    File encoding (see $Encoding)
     * @param string $type        File extension (MIME type)
     *                            For example 'application/pdf'
     * @param string $disposition Disposition to use
     *
     * @return bool
     */
    public function addStringAttachment($string, $filename, $encoding = 'base64', $type = '', $disposition = 'attachment')
    {
        if ($type === '') {
            $type = static::filenameToType($filename);
        }

        $this->string_attachment[] = [
            'string' => $string,
            'name' => $filename,
            'encoding' => $encoding,
            'type' => $type,
            'disposition' => $disposition,
        ];

        return true;
    }

    /**
     * Add an embedded (inline) attachment from a file.
     * This can include images, sounds, and just about any other document type.
     * These differ from 'regular' attachments in that they can be displayed inline with
     * the message body, for example using `<img src="cid:my-image">`.
     * Be sure to first add the attachment with AddEmbeddedImage() and then refer to it using the CID.
     *
     * @param string $path        Path to the attachment
     * @param string $cid         Content ID of the attachment; Use this to reference
     *                            the content when using an <img src="cid:my-image"> tag
     * @param string $name        Overrides the attachment name
     * @param string $encoding    File encoding (see $Encoding)
     * @param string $type        File extension (MIME type)
     *                            For example 'application/pdf'
     * @param string $disposition Disposition to use
     *
     * @return bool
     */
    public function addEmbeddedImage($path, $cid, $name = '', $encoding = 'base64', $type = '', $disposition = 'inline')
    {
        if (!@is_file($path)) {
            $this->SetError($this->Lang('file_access') . $path);
            if ($this->exceptions) {
                throw new Exception($this->Lang('file_access') . $path);
            }

            return false;
        }

        if ($name === '') {
            $name = basename($path);
        }

        if ($type === '') {
            $type = static::filenameToType($path);
        }

        $this->cid[$cid] = [
            'path' => $path,
            'name' => $name,
            'encoding' => $encoding,
            'type' => $type,
            'disposition' => $disposition,
        ];

        return true;
    }

    /**
     * Add an embedded (inline) attachment from a string.
     *
     * @param string $string      The attachment data
     * @param string $cid         Content ID of the attachment; Use this to reference
     *                            the content when using an <img src="cid:my-image"> tag
     * @param string $name        Overrides the attachment name
     * @param string $encoding    File encoding (see $Encoding)
     * @param string $type        File extension (MIME type)
     * @param string $disposition Disposition to use
     *
     * @return bool
     */
    public function addStringEmbeddedImage($string, $cid, $name = '', $encoding = 'base64', $type = '', $disposition = 'inline')
    {
        if ($type === '') {
            $type = static::filenameToType($name);
        }
        //Only count string attachments
        $this->string_emb_attachment[$cid] = [
            'string' => $string,
            'name' => $name,
            'encoding' => $encoding,
            'type' => $type,
            'disposition' => $disposition,
        ];

        return true;
    }

    /**
     * Check if an attachment (embedded or regular) has been added.
     *
     * @param string $cid
     *
     * @return bool
     */
    public function attachmentExists($cid)
    {
        return array_key_exists($cid, $this->cid);
    }

    /**
     * Check if a string-based attachment has been added.
     *
     * @param string $cid
     *
     * @return bool
     */
    public function stringAttachmentExists($cid)
    {
        return array_key_exists($cid, $this->string_emb_attachment);
    }

    /**
     * Return the path of an attachment.
     *
     * @param string $cid
     *
     * @return string
     */
    public function getAttachmentPath($cid)
    {
        return $this->cid[$cid]['path'];
    }

    /**
     * Clear all To recipients.
     *
     * @return PHPMailer
     */
    public function clearAddresses()
    {
        foreach ($this->to as $to) {
            unset($this->all_recipients[strtolower($to[0])]);
        }
        $this->to = [];
        $this->to_name = [];

        return $this;
    }

    /**
     * Clear all CC recipients.
     *
     * @return PHPMailer
     */
    public function clearCCs()
    {
        foreach ($this->cc as $cc) {
            unset($this->all_recipients[strtolower($cc[0])]);
        }
        $this->cc = [];
        $this->cc_name = [];

        return $this;
    }

    /**
     * Clear all BCC recipients.
     *
     * @return PHPMailer
     */
    public function clearBCCs()
    {
        foreach ($this->bcc as $bcc) {
            unset($this->all_recipients[strtolower($bcc[0])]);
        }
        $this->bcc = [];
        $this->bcc_name = [];

        return $this;
    }

    /**
     * Clear all Reply-To recipients.
     *
     * @return PHPMailer
     */
    public function clearReplyTos()
    {
        $this->ReplyTo = [];
        $this->ReplyTo_name = [];

        return $this;
    }

    /**
     * Clear all recipient types.
     *
     * @return PHPMailer
     */
    public function clearAllRecipients()
    {
        $this->to = [];
        $this->to_name = [];
        $this->cc = [];
        $this->cc_name = [];
        $this->bcc = [];
        $this->bcc_name = [];
        $this->all_recipients = [];
        $this->all_recipients_names = [];

        return $this;
    }

    /**
     * Clear all attachments.
     *
     * @return PHPMailer
     */
    public function clearAttachments()
    {
        $this->attachment = [];

        return $this;
    }

    /**
     * Clear all custom headers.
     *
     * @return PHPMailer
     */
    public function clearCustomHeaders()
    {
        $this->CustomHeader = [];

        return $this;
    }

    /**
     * Add a custom header.
     *
     * @param string $name
     * @param string $value
     *
     * @return PHPMailer
     */
    public function addCustomHeader($name, $value = null)
    {
        $this->CustomHeader[] = func_num_args() > 1 ? [$name, $value] : [$name, ''];

        return $this;
    }

    /**
     * Return the custom headers.
     *
     * @return array
     */
    public function getCustomHeaders()
    {
        return $this->CustomHeader;
    }

    /**
     * Create a new message, clearing all prior data.
     */
    public function isHTML($isHtml = true)
    {
        if ($isHtml) {
            $this->ContentType = self::CONTENT_TYPE_TEXT_HTML;
        } else {
            $this->ContentType = self::CONTENT_TYPE_TEXT_PLAIN;
        }
    }

    /**
     * Create a new message, clearing all prior data.
     *
     * @param bool $isSMTP
     */
    public function isSMTP($isSMTP = true)
    {
        if ($isSMTP) {
            $this->Mailer = 'smtp';
        } else {
            $this->Mailer = 'mail';
        }
    }

    /**
     * Create a new message, clearing all prior data.
     *
     * @param bool $isMail
     */
    public function isMail($isMail = true)
    {
        if ($isMail) {
            $this->Mailer = 'mail';
        } else {
            $this->Mailer = 'smtp';
        }
    }

    /**
     * Create a new message, clearing all prior data.
     *
     * @param bool $isSendmail
     */
    public function isSendmail($isSendmail = true)
    {
        if ($isSendmail) {
            $this->Mailer = 'sendmail';
        } else {
            $this->Mailer = 'mail';
        }
    }

    /**
     * Create a new message, clearing all prior data.
     *
     * @param bool $isQmail
     */
    public function isQmail($isQmail = true)
    {
        if ($isQmail) {
            $this->Mailer = 'qmail';
        } else {
            $this->Mailer = 'mail';
        }
    }

    /**
     * Add a new recipient.
     *
     * @param string $address
     * @param string $name
     *
     * @return bool
     *
     * @throws Exception
     */
    public function addRecipient($address, $name = '')
    {
        return $this->addAnAddress('to', $address, $name);
    }

    /**
     * Add a new CC recipient.
     *
     * @param string $address
     * @param string $name
     *
     * @return bool
     *
     * @throws Exception
     */
    public function addCCRecipient($address, $name = '')
    {
        return $this->addAnAddress('cc', $address, $name);
    }

    /**
     * Add a new BCC recipient.
     *
     * @param string $address
     * @param string $name
     *
     * @return bool
     *
     * @throws Exception
     */
    public function addBCCRecipient($address, $name = '')
    {
        return $this->addAnAddress('bcc', $address, $name);
    }

    /**
     * Add a new Reply-To recipient.
     *
     * @param string $address
     * @param string $name
     *
     * @return bool
     *
     * @throws Exception
     */
    public function addReplyToRecipient($address, $name = '')
    {
        return $this->addAnAddress('Reply-To', $address, $name);
    }

    /**
     * Set the Sender address.
     *
     * @param string $address
     *
     * @return bool
     */
    public function setSender($address)
    {
        $this->Sender = $address;
        if (!static::validateAddress($this->Sender)) {
            $this->SetError($this->Lang('invalid_address') . ' ' . $this->Sender);

            return false;
        }

        return true;
    }

    /**
     * Get the Sender address.
     *
     * @return string
     */
    public function getSender()
    {
        return $this->Sender;
    }

    /**
     * Set the From address.
     *
     * @param string $address
     * @param string $name
     *
     * @return bool
     *
     * @throws Exception
     */
    public function setFromAddress($address, $name = '')
    {
        return $this->setFrom($address, $name);
    }

    /**
     * Return the From address.
     *
     * @return string
     */
    public function getFromAddress()
    {
        return $this->From;
    }

    /**
     * Return the From name.
     *
     * @return string
     */
    public function getFromName()
    {
        return $this->FromName;
    }

    /**
     * Set the message's character set.
     *
     * @param string $charSet
     */
    public function setCharSet($charSet)
    {
        $this->CharSet = $charSet;
    }

    /**
     * Get the message's character set.
     *
     * @return string
     */
    public function getCharSet()
    {
        return $this->CharSet;
    }

    /**
     * Set the message's content type.
     *
     * @param string $contentType
     */
    public function setContentType($contentType)
    {
        $this->ContentType = $contentType;
    }

    /**
     * Get the message's content type.
     *
     * @return string
     */
    public function getContentType()
    {
        return $this->ContentType;
    }

    /**
     * Set the message's encoding.
     *
     * @param string $encoding
     */
    public function setEncoding($encoding)
    {
        $this->Encoding = $encoding;
    }

    /**
     * Get the message's encoding.
     *
     * @return string
     */
    public function getEncoding()
    {
        return $this->Encoding;
    }

    /**
     * Set the message's error info.
     *
     * @param string $errorInfo
     */
    public function setErrorInfo($errorInfo)
    {
        $this->ErrorInfo = $errorInfo;
    }

    /**
     * Get the message's error info.
     *
     * @return string
     */
    public function getErrorInfo()
    {
        return $this->ErrorInfo;
    }

    /**
     * Set the message's word wrap.
     *
     * @param int $wordWrap
     */
    public function setWordWrap($wordWrap)
    {
        $this->WordWrap = $wordWrap;
    }

    /**
     * Get the message's word wrap.
     *
     * @return int
     */
    public function getWordWrap()
    {
        return $this->WordWrap;
    }

    /**
     * Set the mailer.
     *
     * @param string $mailer
     */
    public function setMailer($mailer)
    {
        $this->Mailer = $mailer;
    }

    /**
     * Get the mailer.
     *
     * @return string
     */
    public function getMailer()
    {
        return $this->Mailer;
    }

    /**
     * Set the sendmail path.
     *
     * @param string $sendmail
     */
    public function setSendmail($sendmail)
    {
        $this->Sendmail = $sendmail;
    }

    /**
     * Get the sendmail path.
     *
     * @return string
     */
    public function getSendmail()
    {
        return $this->Sendmail;
    }

    /**
     * Add a generic attachment from a path on the filesystem.
     *
     * @param string $path
     * @param string $name
     * @param string $encoding
     * @param string $type
     * @param string $disposition
     *
     * @return bool
     *
     * @throws Exception
     */
    public function addAttachmentFile($path, $name = '', $encoding = 'base64', $type = '', $disposition = 'attachment')
    {
        return $this->addAttachment($path, $name, $encoding, $type, $disposition);
    }

    /**
     * Add a string or binary attachment (non-filesystem).
     *
     * @param string $string
     * @param string $filename
     * @param string $encoding
     * @param string $type
     * @param string $disposition
     *
     * @return bool
     */
    public function addStringAttachmentFile(
        $string,
        $filename,
        $encoding = 'base64',
        $type = '',
        $disposition = 'attachment'
    )
    {
        return $this->addStringAttachment($string, $filename, $encoding, $type, $disposition);
    }

    /**
     * Add an embedded image from a file.
     *
     * @param string $path
     * @param string $cid
     * @param string $name
     * @param string $encoding
     * @param string $type
     * @param string $disposition
     *
     * @return bool
     *
     * @throws Exception
     */
    public function addEmbeddedImageFile(
        $path,
        $cid,
        $name = '',
        $encoding = 'base64',
        $type = '',
        $disposition = 'inline'
    )
    {
        return $this->addEmbeddedImage($path, $cid, $name, $encoding, $type, $disposition);
    }

    /**
     * Add an embedded image from a string.
     *
     * @param string $string
     * @param string $cid
     * @param string $name
     * @param string $encoding
     * @param string $type
     * @param string $disposition
     *
     * @return bool
     */
    public function addStringEmbeddedImageFile(
        $string,
        $cid,
        $name = '',
        $encoding = 'base64',
        $type = '',
        $disposition = 'inline'
    )
    {
        return $this->addStringEmbeddedImage($string, $cid, $name, $encoding, $type, $disposition);
    }

    /**
     * Returns the most recent mailer error message.
     *
     * @return string
     */
    public function getError()
    {
        return $this->ErrorInfo;
    }

    /**
     * Add an error message to the error container.
     *
     * @param string $msg
     */
    protected function SetError($msg)
    {
        ++$this->error_count;
        $this->ErrorInfo = $msg;
    }

    /**
     * Load a language file and return the specified string.
     *
     * @param string $key The key of the language string to return
     *
     * @return string
     */
    protected function Lang($key)
    {
        if (count($this->language) < 1) {
            $this->setLanguage(); //Load the default language
        }

        if (array_key_exists($key, $this->language)) {
            if ($key === 'smtp_connect_failed') {
                //Include a link to troubleshooting docs on SMTP connection failure
                //This is by far the most common problem people have
                return $this->language[$key] . ' https://github.com/PHPMailer/PHPMailer/wiki/Troubleshooting';
            }

            return $this->language[$key];
        }

        //Return the key itself if not found
        return $key;
    }

    /**
     * Check if an error occurred.
     *
     * @return bool
     */
    public function isError()
    {
        return $this->error_count > 0;
    }

    /**
     * Format an address for use in a message header.
     *
     * @param string $address
     * @param string $name
     *
     * @return string
     */
    protected function addrFormat($address, $name = '')
    {
        if (empty($name)) {
            return $this->encodeAddress($address);
        }

        return $this->encodeHeader($this->secureHeader($name), 'phrase') . ' <' . $this->encodeAddress($address) . '>';
    }

    /**
     * Add an address to one of the recipient arrays, formatted for the message header.
     *
     * @param string $kind
     * @param array  $addr
     * @param array  $names
     *
     * @return string
     */
    protected function addrAppend($kind, $addr, $names = [])
    {
        $result = '';
        if (count($addr) > 0) {
            $addresses = [];
            foreach ($addr as $address) {
                if (isset($names[strtolower($address)])) {
                    $addresses[] = $this->addrFormat($address, $names[strtolower($address)]);
                } else {
                    $addresses[] = $this->addrFormat($address);
                }
            }
            $result .= $this->headerLine($kind, implode(', ', $addresses));
        }

        return $result;
    }

    /**
     * Word-wrap message.
     *
     * @param string $message
     * @param int    $length
     * @param bool   $qp_mode
     *
     * @return string
     */
    public function wrapText($message, $length, $qp_mode = false)
    {
        if ($qp_mode) {
            $soft_break = sprintf(' =%s', static::LE);
        } else {
            $soft_break = static::LE;
        }
        //If utf-8 encoding is used, we will need to make sure there are no
        //overlong sequences on wrapping points
        $is_utf8 = strtolower($this->CharSet) === self::CHARSET_UTF8;
        $lelen = strlen($soft_break);

        $lines = explode(static::LE, $message);
        $message = '';
        foreach ($lines as $line) {
            $words = explode(' ', $line);
            $buf = '';
            $firstword = true;
            foreach ($words as $word) {
                if ($qp_mode && (strlen($word) > $length)) {
                    $space_left = $length - strlen($buf) - $lelen;
                    if (!$firstword) {
                        $buf .= ' ';
                        --$space_left;
                    }
                    $len = strlen($word);
                    $encoded_word = $this->encodeQ($word, $this->CharSet);
                    $qplen = strlen($encoded_word);
                    $word_buffer = '';
                    $i = 0;
                    while ($i < $qplen) {
                        $char = $encoded_word[$i];
                        $char_len = 1;
                        if ($char === '=') {
                            $char_len = 3;
                        }
                        if (strlen($word_buffer) + $char_len > $space_left) {
                            $buf .= $word_buffer . $soft_break;
                            $word_buffer = '';
                            $space_left = $length;
                        }
                        $word_buffer .= substr($encoded_word, $i, $char_len);
                        $i += $char_len;
                    }
                    $buf .= $word_buffer;
                    $firstword = false;
                } else {
                    $buf_o = $buf;
                    if (!$firstword) {
                        $buf .= ' ';
                    }
                    $buf .= $word;

                    if (strlen($buf) > $length && $buf_o !== '') {
                        $message .= $buf_o . $soft_break;
                        $buf = $word;
                    }
                }
                $firstword = false;
            }
            $message .= $buf . static::LE;
        }

        return $message;
    }

    /**
     * Get the word-wrapped message.
     *
     * @return string
     */
    public function getWrappedBody()
    {
        return $this->wrapText($this->Body, $this->WordWrap);
    }

    /**
     * Get the word-wrapped alternate message.
     *
     * @return string
     */
    public function getWrappedAltBody()
    {
        return $this->wrapText($this->AltBody, $this->WordWrap);
    }

    /**
     * Set the message's character set and then encode the string.
     *
     * @param string $str
     * @param string $encoding
     *
     * @return string
     */
    public function encodeString($str, $encoding = '')
    {
        if ($encoding === '') {
            $encoding = $this->Encoding;
        }
        $encoded = '';
        switch (strtolower($encoding)) {
            case 'base64':
                $encoded = chunk_split(base64_encode($str), 76, static::LE);
                break;
            case '7bit':
            case '8bit':
                $encoded = $this->fixEOL($str);
                //Make sure it ends with a line break
                if (substr($encoded, -strlen(static::LE)) !== static::LE) {
                    $encoded .= static::LE;
                }
                break;
            case 'binary':
                $encoded = $str;
                break;
            case 'quoted-printable':
                $encoded = $this->encodeQP($str);
                break;
            default:
                $this->SetError($this->Lang('encoding') . $encoding);
                break;
        }

        return $encoded;
    }

    /**
     * Encode a string in requested format.
     * Returns an empty string on failure.
     *
     * @param string $str The text to encode
     * @param string $encoding The encoding to use; one of 'base64', 'quoted-printable'
     *
     * @return string
     */
    public function encodeFile($path, $encoding = 'base64')
    {
        try {
            if (!is_readable($path)) {
                throw new Exception($this->Lang('file_open') . $path, self::STOP_CONTINUE);
            }
            if (function_exists('get_magic_quotes') && get_magic_quotes_runtime()) {
                $magic_quotes = true;
            } else {
                $magic_quotes = false;
            }
            $file_buffer = file_get_contents($path);
            if ($file_buffer === false) {
                throw new Exception($this->Lang('file_read') . $path, self::STOP_CONTINUE);
            }
            $file_buffer = $this->encodeString($file_buffer, $encoding);

            return $file_buffer;
        } catch (Exception $e) {
            $this->SetError($e->getMessage());

            return '';
        }
    }

    /**
     * Encode a header string, folding if necessary.
     *
     * @param string $str The header string to encode
     * @param string $position What context the string is in
     *
     * @return string
     */
    public function encodeHeader($str, $position = 'text')
    {
        $match = [];
        //We need to filter out any stray line breaks to prevent header injection
        $str = str_replace(["\r", "\n"], '', $str);

        //Simple headers (including those that have already been encoded), should just be passed through
        //Also saves us from re-encoding headers with multiple instances of the same name
        if ($this->has8bitChars($str) && self::isUnicode($str)) {
            return $str;
        }

        if (!$this->has8bitChars($str)) {
            //No need to encode
            return $str;
        }

        //Can we do a simple base64 encode?
        //"A safe length for a 227-character string, for example, is 80 characters."
        //@see https://www.ietf.org/rfc/rfc2047.txt
        if (strlen($str) < 75 && $position !== 'phrase') {
            return $this->encodeB($str);
        }

        //The string is long, so we have to split it up
        $pieces = preg_split('/ /', $str, -1, PREG_SPLIT_NO_EMPTY);
        $encoded_string = '';
        $charSet = $this->CharSet;
        if (!empty($this->EncodingCharSet)) {
            $charSet = $this->EncodingCharSet;
        }

        foreach ($pieces as $piece) {
            $encoded_string .= $this->encodeQ($piece, $charSet) . ' ';
        }

        return rtrim($encoded_string);
    }

    /**
     * Encode a string in Base64 format.
     *
     * @param string $str
     *
     * @return string
     */
    public function encodeB($str)
    {
        if (empty($str)) {
            return '';
        }
        $charSet = $this->CharSet;
        if (!empty($this->EncodingCharSet)) {
            $charSet = $this->EncodingCharSet;
        }

        return '=?' . $charSet . '?B?' . base64_encode($str) . '?=';
    }

    /**
     * Encode a string in Quoted-Printable format.
     *
     * @param string $str
     * @param string $charSet
     *
     * @return string
     */
    public function encodeQ($str, $charSet = '')
    {
        if (empty($charSet)) {
            $charSet = $this->CharSet;
        }
        $str = str_replace(
            ['?', ' ', '_', '='],
            ['=3F', '=20', '=5F', '=3D'],
            $str
        );

        return '=?' . $charSet . '?Q?' . $str . '?=';
    }

    /**
     * Send a message.
     *
     * @return bool
     *
     * @throws Exception
     */
    public function send()
    {
        try {
            if (!$this->preSend()) {
                return false;
            }

            return $this->postSend();
        } catch (Exception $e) {
            $this->mailHeader = '';
            $this->SetError($e->getMessage());
            if ($this->exceptions) {
                throw $e;
            }
        }

        return false;
    }

    /**
     * Add a header line.
     *
     * @param string $name
     * @param string $value
     *
     * @return string
     */
    protected function headerLine($name, $value)
    {
        return $name . ': ' . $value . static::LE;
    }

    /**
     * Return a formatted date string.
     *
     * @return string
     */
    public static function rfcDate()
    {
        //Set the time zone to the same format as the Date header
        return gmdate('D, j M Y H:i:s O');
    }

    /**
     * Get the server hostname.
     *
     * @return string
     */
    protected function serverHostname()
    {
        $result = 'localhost.localdomain';
        if (!empty($this->Hostname)) {
            $result = $this->Hostname;
        } elseif (isset($_SERVER) && array_key_exists('SERVER_NAME', $_SERVER) && !empty($_SERVER['SERVER_NAME'])) {
            $result = $_SERVER['SERVER_NAME'];
        } elseif (function_exists('gethostname') && gethostname() !== false) {
            $result = gethostname();
        }

        return $result;
    }

    /**
     * Get a unique ID.
     *
     * @return string
     */
    protected function generateId()
    {
        $len = 32;
        $bytes = '';
        if (function_exists('random_bytes')) {
            try {
                $bytes = random_bytes($len);
            } catch (\Exception $e) {
                //Do nothing
            }
        } elseif (function_exists('openssl_random_pseudo_bytes')) {
            $bytes = openssl_random_pseudo_bytes($len);
        }
        if ($bytes === '') {
            //We failed to produce a proper random string, so make do.
            //Use a hash of something that should be unique to this instance
            $bytes = hash('sha256', uniqid((string) mt_rand(), true), true);
        }

        //We don't want characters that are invalid in Message-IDs,
        //but base64 will be fine for this
        return str_replace(['=', '+', '/'], '', base64_encode($bytes));
    }

    /**
     * Get the mail header.
     *
     * @return string
     *
     * @deprecated Use getMIMEHeader() instead
     */
    public function getMailHeader()
    {
        return $this->MIMEHeader;
    }

    /**
     * Get the MIME header.
     *
     * @return string
     */
    public function getMIMEHeader()
    {
        return $this->MIMEHeader;
    }

    /**
     * Get the MIME body.
     *
     * @return string
     */
    public function getMIMEBody()
    {
        return $this->MIMEBody;
    }

    /**
     * Get the mail message.
     *
     * @return string
     */
    public function getMailMessage()
    {
        return $this->SentMIMEMessage;
    }

    /**
     * Attach all file, string, and binary attachments to the message.
     * Returns an empty string on failure.
     *
     * @param string $boundaryLine
     * @param string $boundaryMixed
     *
     * @return string
     *
     * @throws Exception
     */
    protected function attachAll($boundaryLine, $boundaryMixed)
    {
        //Return text of body
        $mime = [];
        $cidUniq = [];
        $incl = [];

        //Add all attachments
        foreach ($this->attachment as $attachment) {
            //Check for string attachment
            $bString = $attachment['string'] ?? null;
            if ($bString) {
                $string = $attachment['string'];
            } else {
                $path = $attachment['path'];
            }

            if (in_array($attachment['path'], $incl, true)) {
                continue;
            }
            $incl[] = $attachment['path'];
            $name = $attachment['name'];
            $encoding = $attachment['encoding'];
            $type = $attachment['type'];
            $disposition = $attachment['disposition'];
            $cid = $attachment['cid'] ?? null;
            if ($disposition === 'inline' && isset($cidUniq[$cid])) {
                continue;
            }
            $cidUniq[$cid] = true;

            $mime[] = sprintf('--%s%s', $boundaryLine, static::LE);
            //Only include disposition if it's not inline
            if ($disposition !== 'inline') {
                $mime[] = sprintf(
                    'Content-Disposition: %s; filename="%s"%s',
                    $disposition,
                    $this->encodeHeader($name),
                    static::LE
                );
            }

            //Define headers
            if ($bString) {
                $mime[] = sprintf(
                    'Content-Type: %s; name="%s"%s',
                    $type,
                    $this->encodeHeader($name),
                    static::LE
                );
                $mime[] = sprintf('Content-Transfer-Encoding: %s%s', $encoding, static::LE);
                if ($disposition === 'inline') {
                    $mime[] = sprintf('Content-ID: <%s>%s', $cid, static::LE);
                }

                $mime[] = static::LE;
                //Encode string attachment
                $mime[] = $this->encodeString($string, $encoding);
                $mime[] = static::LE . static::LE;
            } else {
                $mime[] = sprintf(
                    'Content-Type: %s; name="%s"%s',
                    $type,
                    $this->encodeHeader($name),
                    static::LE
                );
                $mime[] = sprintf('Content-Transfer-Encoding: %s%s', $encoding, static::LE);
                if ($disposition === 'inline') {
                    $mime[] = sprintf('Content-ID: <%s>%s', $cid, static::LE);
                }

                $mime[] = static::LE;
                //Encode file attachment
                $mime[] = $this->encodeFile($path, $encoding);
                $mime[] = static::LE . static::LE;
            }
        }

        if (count($mime) > 0) {
            $mime[] = sprintf('--%s--%s', $boundaryLine, static::LE);
        } else {
            //No attachments, so return empty string
            return '';
        }

        return implode('', $mime);
    }

    /**
     * Get the end-of-line string.
     *
     * @return string
     */
    public static function getLE()
    {
        return static::LE;
    }

    /**
     * Fix CVE-2016-10033 and CVE-2016-10045, CVE-2018-19296 security vulnerabilities.
     *
     * @param string $str
     *
     * @return string
     */
    protected function secureHeader($str)
    {
        return trim(str_replace(["\r", "\n"], '', $str));
    }

    /**
     * Check if a string contains 8-bit characters.
     *
     * @param string $text
     *
     * @return bool
     */
    public static function has8bitChars($text)
    {
        return (bool) preg_match('/[\x80-\xFF]/', $text);
    }

    /**
     * Normalize line endings to the current LE.
     *
     * @param string $str
     *
     * @return string
     */
    public static function normalizeBreaks($str)
    {
        //Normalise to \n
        $noly = str_replace("\r\n", "\n", $str);
        //Now convert \n to matching EOL for the current OS
        $noly = str_replace("\n", static::LE, $noly);

        return $noly;
    }

    /**
     * Set the public key for DKIM signing.
     *
     * @param string $publicKey
     */
    public function setDKIMpublickey($publicKey)
    {
        $this->DKIM_public = $publicKey;
    }

    /**
     * Get the public key for DKIM signing.
     *
     * @return string
     */
    public function getDKIMpublickey()
    {
        return $this->DKIM_public;
    }

    /**
     * Set the DKIM selector.
     *
     * @param string $selector
     */
    public function setDKIMselector($selector)
    {
        $this->DKIM_selector = $selector;
    }

    /**
     * Get the DKIM selector.
     *
     * @return string
     */
    public function getDKIMselector()
    {
        return $this->DKIM_selector;
    }

    /**
     * Set the DKIM identity.
     *
     * @param string $identity
     */
    public function setDKIMidentity($identity)
    {
        $this->DKIM_identity = $identity;
    }

    /**
     * Get the DKIM identity.
     *
     * @return string
     */
    public function getDKIMidentity()
    {
        return $this->DKIM_identity;
    }

    /**
     * Set the DKIM passphrase.
     *
     * @param string $passphrase
     */
    public function setDKIMpassphrase($passphrase)
    {
        $this->DKIM_passphrase = $passphrase;
    }

    /**
     * Get the DKIM passphrase.
     *
     * @return string
     */
    public function getDKIMpassphrase()
    {
        return $this->DKIM_passphrase;
    }

    /**
     * Set the DKIM domain.
     *
     * @param string $domain
     */
    public function setDKIMdomain($domain)
    {
        $this->DKIM_domain = $domain;
    }

    /**
     * Get the DKIM domain.
     *
     * @return string
     */
    public function getDKIMdomain()
    {
        return $this->DKIM_domain;
    }

    /**
     * Set the DKIM private key file.
     *
     * @param string $privateKey
     */
    public function setDKIMprivate($privateKey)
    {
        $this->DKIM_private = $privateKey;
    }

    /**
     * Get the DKIM private key file.
     *
     * @return string
     */
    public function getDKIMprivate()
    {
        return $this->DKIM_private;
    }

    /**
     * Set the DKIM private key string.
     *
     * @param string $privateKeyString
     */
    public function setDKIMprivateString($privateKeyString)
    {
        $this->DKIM_private_string = $privateKeyString;
    }

    /**
     * Get the DKIM private key string.
     *
     * @return string
     */
    public function getDKIMprivateString()
    {
        return $this->DKIM_private_string;
    }

    /**
     * Set the DKIM signature algorithm.
     *
     * @param string $hash
     */
    public function setDKIMhash($hash)
    {
        $this->DKIM_hash = $hash;
    }

    /**
     * Get the DKIM signature algorithm.
     *
     * @return string
     */
    public function getDKIMhash()
    {
        return $this->DKIM_hash;
    }

    /**
     * Set the DKIM canonicalization method.
     *
     * @param string $canonical
     */
    public function setDKIMcanonical($canonical)
    {
        $this->DKIM_canonical = $canonical;
    }

    /**
     * Get the DKIM canonicalization method.
     *
     * @return string
     */
    public function getDKIMcanonical()
    {
        return $this->DKIM_canonical;
    }

    /**
     * Set the VERP address.
     *
     * @param bool $doVerp
     */
    public function setVerp($doVerp)
    {
        $this->do_verp = $doVerp;
    }

    /**
     * Get the VERP address.
     *
     * @return bool
     */
    public function getVerp()
    {
        return $this->do_verp;
    }

    /**
     * Set the DKIM signature.
     *
     * @param string $signature
     */
    public function setDKIMsignature($signature)
    {
        $this->DKIM_signature = $signature;
    }

    /**
     * Get the DKIM signature.
     *
     * @return string
     */
    public function getDKIMsignature()
    {
        return $this->DKIM_signature;
    }

    /**
     * Set the temporary file path.
     *
     * @param string $path
     */
    public function setTempPath($path)
    {
        $this->temp_file_path = $path;
    }

    /**
     * Get the temporary file path.
     *
     * @return string
     */
    public function getTempPath()
    {
        return $this->temp_file_path;
    }

    /**
     * Set the DNS lookup function.
     *
     * @param callable $lookup
     */
    public function setDNSlookupFunction($lookup)
    {
        $this->dns_lookup_function = $lookup;
    }

    /**

     * Get the DNS lookup function.
     *
     * @return callable
     */
    public function getDNSlookupFunction()
    {
        return $this->dns_lookup_function;
    }

    /**
     * Perform a DNS lookup for a given domain.
     *
     * @param string $name
     * @param string $type
     *
     * @return array
     */
    protected function dnsLookup($name, $type)
    {
        if (is_callable($this->dns_lookup_function)) {
            return call_user_func($this->dns_lookup_function, $name, $type);
        }

        //This is a poor-man's DNS lookup, but it will have to do if we can't do a real one
        //It will time out if the host is not found, so it's not ideal
        //but it's better than nothing.
        $result = [];
        if (function_exists('dns_get_record')) {
            $records = dns_get_record($name, DNS_A + DNS_AAAA);
            if ($records) {
                foreach ($records as $record) {
                    if ($type === 'A' && isset($record['ip'])) {
                        $result[] = $record['ip'];
                    } elseif ($type === 'AAAA' && isset($record['ipv6'])) {
                        $result[] = $record['ipv6'];
                    }
                }
            }
        }

        return $result;
    }

    /**
     * Fix the end of line character to make it RFC-compliant.
     *
     * @param string $str
     *
     * @return string
     */
    protected static function fixEOL($str)
    {
        //Normalise to \n
        $noly = str_replace("\r\n", "\n", $str);
        //Now convert \n to matching EOL for the current OS
        $noly = str_replace("\n", static::LE, $noly);

        return $noly;
    }

    /**
     * Encode a string in quoted-printable format.
     *
     * @param string $string
     *
     * @return string
     */
    public function encodeQP($string)
    {
        return $this->normalizeBreaks(quoted_printable_encode($string));
    }

    /**
     * Decode a string from quoted-printable format.
     *
     * @param string $string
     *
     * @return string
     */
    public function decodeQP($string)
    {
        return quoted_printable_decode($string);
    }

    /**
     * Convert a string to RFC 2047 'Q' encoded format.
     *
     * @param string $str
     * @param string $charset
     *
     * @return string
     *
     * @deprecated Use encodeQ() instead
     */
    public function encodeQprintable($str, $charset = '')
    {
        return $this->encodeQ($str, $charset);
    }

    /**
     * Convert a string from RFC 2047 'Q' encoded format.
     *
     * @param string $str
     *
     * @return string
     */
    public function decodeQprintable($str)
    {
        $parts = preg_split('/(=\?[^?]+\?[Qq]\?[^?]+\?=)/', $str, -1, PREG_SPLIT_DELIM_CAPTURE);
        $decoded = '';
        foreach ($parts as $part) {
            if (strpos($part, '=?') === 0) {
                $matches = [];
                if (preg_match('/=\?([^?]+)\?[Qq]\?([^?]+)\?=/', $part, $matches)) {
                    $decoded .= quoted_printable_decode($matches[2]);
                }
            } else {
                $decoded .= $part;
            }
        }

        return $decoded;
    }

    /**
     * Return the filename of the language file for the given language.
     *
     * @param string $langcode
     * @param string $lang_path
     *
     * @return string
     */
    public function getLanguageFilename($langcode = 'en', $lang_path = '')
    {
        if (empty($lang_path)) {
            $lang_path = $this->language_path;
        }
        if (file_exists($lang_path . 'phpmailer.lang-' . $langcode . '.php')) {
            return $lang_path . 'phpmailer.lang-' . $langcode . '.php';
        }

        return '';
    }

    /**
     * Returns a string with specified number of tabs.
     *
     * @param int $tab
     *
     * @return string
     */
    protected static function tab($tab)
    {
        return str_repeat("\t", $tab);
    }

    /**
     * Get the MIME type for a file.
     *
     * @param string $filename
     *
     * @return string
     */
    public static function filenameToType($filename)
    {
        //In case the path is a URL, strip any query string
        $qpos = strpos($filename, '?');
        if (false !== $qpos) {
            $filename = substr($filename, 0, $qpos);
        }
        $pathinfo = self::mb_pathinfo($filename);
        $ext = '';
        if (isset($pathinfo['extension'])) {
            $ext = strtolower($pathinfo['extension']);
        }
        if (empty($ext)) {
            return 'application/octet-stream';
        }
        $mimes = self::getMIMEtypes();
        if (isset($mimes[$ext])) {
            return $mimes[$ext];
        }

        return 'application/octet-stream';
    }

    /**
     * Get the array of MIME types.
     *
     * @return array
     */
    protected static function getMIMEtypes()
    {
        return [
            'ai' => 'application/postscript',
            'aif' => 'audio/x-aiff',
            'aifc' => 'audio/x-aiff',
            'aiff' => 'audio/x-aiff',
            'asc' => 'text/plain',
            'asf' => 'video/x-ms-asf',
            'asx' => 'video/x-ms-asf',
            'au' => 'audio/basic',
            'avi' => 'video/x-msvideo',
            'bcpio' => 'application/x-bcpio',
            'bin' => 'application/octet-stream',
            'bmp' => 'image/bmp',
            'c' => 'text/plain',
            'cc' => 'text/plain',
            'cpio' => 'application/x-cpio',
            'cpt' => 'application/mac-compactpro',
            'csh' => 'application/x-csh',
            'css' => 'text/css',
            'dcr' => 'application/x-director',
            'dir' => 'application/x-director',
            'dms' => 'application/octet-stream',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'dotx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.template',
            'docm' => 'application/vnd.ms-word.document.macroEnabled.12',
            'dotm' => 'application/vnd.ms-word.template.macroEnabled.12',
            'dvi' => 'application/x-dvi',
            'dxr' => 'application/x-director',
            'eps' => 'application/postscript',
            'etx' => 'text/x-setext',
            'exe' => 'application/octet-stream',
            'ez' => 'application/andrew-inset',
            'gif' => 'image/gif',
            'gtar' => 'application/x-gtar',
            'h' => 'text/plain',
            'hdf' => 'application/x-hdf',
            'hqx' => 'application/mac-binhex40',
            'htm' => 'text/html',
            'html' => 'text/html',
            'ice' => 'x-conference/x-cooltalk',
            'ief' => 'image/ief',
            'iges' => 'model/iges',
            'igs' => 'model/iges',
            'jpe' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'jpg' => 'image/jpeg',
            'js' => 'application/x-javascript',
            'kar' => 'audio/midi',
            'latex' => 'application/x-latex',
            'lha' => 'application/octet-stream',
            'lzh' => 'application/octet-stream',
            'm' => 'text/plain',
            'man' => 'application/x-troff-man',
            'me' => 'application/x-troff-me',
            'mesh' => 'model/mesh',
            'mid' => 'audio/midi',
            'midi' => 'audio/midi',
            'mif' => 'application/vnd.mif',
            'mov' => 'video/quicktime',
            'movie' => 'video/x-sgi-movie',
            'mp2' => 'audio/mpeg',
            'mp3' => 'audio/mpeg',
            'mpe' => 'video/mpeg',
            'mpeg' => 'video/mpeg',
            'mpg' => 'video/mpeg',
            'mpga' => 'audio/mpeg',
            'ms' => 'application/x-troff-ms',
            'msh' => 'model/mesh',
            'mxu' => 'video/vnd.mpegurl',
            'nc' => 'application/x-netcdf',
            'oda' => 'application/oda',
            'pbm' => 'image/x-portable-bitmap',
            'pdb' => 'chemical/x-pdb',
            'pdf' => 'application/pdf',
            'pgm' => 'image/x-portable-graymap',
            'pgn' => 'application/x-chess-pgn',
            'png' => 'image/png',
            'pnm' => 'image/x-portable-anymap',
            'ppm' => 'image/x-portable-pixmap',
            'ppt' => 'application/vnd.ms-powerpoint',
            'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'potx' => 'application/vnd.openxmlformats-officedocument.presentationml.template',
            'ppsx' => 'application/vnd.openxmlformats-officedocument.presentationml.slideshow',
            'ppam' => 'application/vnd.ms-powerpoint.addin.macroEnabled.12',
            'pptm' => 'application/vnd.ms-powerpoint.presentation.macroEnabled.12',
            'potm' => 'application/vnd.ms-powerpoint.template.macroEnabled.12',
            'ppsm' => 'application/vnd.ms-powerpoint.slideshow.macroEnabled.12',
            'ps' => 'application/postscript',
            'qt' => 'video/quicktime',
            'ra' => 'audio/x-realaudio',
            'ram' => 'audio/x-pn-realaudio',
            'ras' => 'image/x-cmu-raster',
            'rgb' => 'image/x-rgb',
            'rm' => 'audio/x-pn-realaudio',
            'roff' => 'application/x-troff',
            'rpm' => 'audio/x-pn-realaudio-plugin',
            'rtf' => 'text/rtf',
            'rtx' => 'text/richtext',
            'sgm' => 'text/sgml',
            'sgml' => 'text/sgml',
            'sh' => 'application/x-sh',
            'shar' => 'application/x-shar',
            'silo' => 'model/mesh',
            'sit' => 'application/x-stuffit',
            'skd' => 'application/x-koan',
            'skm' => 'application/x-koan',
            'skp' => 'application/x-koan',
            'skt' => 'application/x-koan',
            'smi' => 'application/smil',
            'smil' => 'application/smil',
            'snd' => 'audio/basic',
            'so' => 'application/octet-stream',
            'spl' => 'application/x-futuresplash',
            'src' => 'application/x-wais-source',
            'sv4cpio' => 'application/x-sv4cpio',
            'sv4crc' => 'application/x-sv4crc',
            'svg' => 'image/svg+xml',
            'swf' => 'application/x-shockwave-flash',
            't' => 'application/x-troff',
            'tar' => 'application/x-tar',
            'tcl' => 'application/x-tcl',
            'tex' => 'application/x-tex',
            'texi' => 'application/x-texinfo',
            'texinfo' => 'application/x-texinfo',
            'tif' => 'image/tiff',
            'tiff' => 'image/tiff',
            'tr' => 'application/x-troff',
            'tsv' => 'text/tab-separated-values',
            'txt' => 'text/plain',
            'ustar' => 'application/x-ustar',
            'vcd' => 'application/x-cdlink',
            'vrml' => 'model/vrml',
            'wav' => 'audio/x-wav',
            'wbmp' => 'image/vnd.wap.wbmp',
            'wml' => 'text/vnd.wap.wml',
            'wmlc' => 'application/vnd.wap.wmlc',
            'wmls' => 'text/vnd.wap.wmlscript',
            'wmlsc' => 'application/vnd.wap.wmlscriptc',
            'wrl' => 'model/vrml',
            'xbm' => 'image/x-xbitmap',
            'xht' => 'application/xhtml+xml',
            'xhtml' => 'application/xhtml+xml',
            'xls' => 'application/vnd.ms-excel',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'xltx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.template',
            'xlsm' => 'application/vnd.ms-excel.sheet.macroEnabled.12',
            'xltm' => 'application/vnd.ms-excel.template.macroEnabled.12',
            'xlam' => 'application/vnd.ms-excel.addin.macroEnabled.12',
            'xlsb' => 'application/vnd.ms-excel.sheet.binary.macroEnabled.12',
            'xml' => 'text/xml',
            'xpm' => 'image/x-xpixmap',
            'xsl' => 'text/xml',
            'xwd' => 'image/x-xwindowdump',
            'xyz' => 'chemical/x-pdb',
            'zip' => 'application/zip',
        ];
    }

    /**
     * Multibyte-safe `pathinfo()` replacement.
     * Drop-in replacement for pathinfo(), but is safe for UTF-8 strings.
     *
     * @param string $path
     *
     * @return array
     */
    protected static function mb_pathinfo($path)
    {
        $ret = ['dirname' => '', 'basename' => '', 'extension' => '', 'filename' => ''];
        $pathinfo = [];
        if (preg_match('%^(.*?)[\\/]*(([^/\\]*?)(\.(.[^.\\/]+?))?)$%', $path, $pathinfo)) {
            $ret['dirname'] = $pathinfo[1];
            $ret['basename'] = $pathinfo[2];
            if (array_key_exists(5, $pathinfo)) {
                $ret['extension'] = $pathinfo[5];
            }
            $ret['filename'] = $pathinfo[3];
        }

        return $ret;
    }

    /**
     * Convert HTML to a plain-text version.
     *
     * @param string $html
     * @param array  $options
     *
     * @return string
     *
     * @throws Exception
     */
    public function html2text($html, $options = [])
    {
        $converter = new HTML2Text($html, $options);

        return $converter->getText();
    }

    /**
     * Get the OAuth instance.
     *
     * @return OAuth
     *
     * @throws Exception
     */
    public function getOAuth()
    {
        if (null === $this->oauth) {
            $this->oauth = new OAuth();
        }

        return $this->oauth;
    }

    /**
     * Set the OAuth instance.
     *
     * @param OAuth $oauth
     */
    public function setOAuth(OAuth $oauth)
    {
        $this->oauth = $oauth;
    }

    /**
     * Get the SMTP connection options.
     *
     * @return array
     */
    public function getSMTPconnectOptions()
    {
        return $this->smtpConnectionOptions;
    }

    /**
     * Set the SMTP connection options.
     *
     * @param array $options
     */
    public function setSMTPconnectOptions(array $options)
    {
        $this->smtpConnectionOptions = $options;
    }
}
