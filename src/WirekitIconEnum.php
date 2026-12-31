<?php

declare(strict_types=1);

namespace Juaniquillo\WirekitBackendComponents;

/**
 * Semantic icon aliases from WireKit's default heroicons preset.
 *
 * Values are alias names for the `icon` component's `name` attribute,
 * so a case can be passed straight to `WirekitIconUtil`:
 *
 *     WirekitIconUtil::make(WirekitIconEnum::CHECK);
 *
 * Applications configured with another WireKit icon preset (lucide,
 * phosphor, tabler, ...) should pass that preset's alias names as
 * strings instead. Rendering still requires blade-icons and an icon
 * set in the consuming application.
 *
 * Regenerate with: composer icons:enum
 */
enum WirekitIconEnum: string
{
    case ARCHIVE = 'archive';
    case ARROW_DOWN = 'arrow-down';
    case ARROW_LEFT = 'arrow-left';
    case ARROW_RIGHT = 'arrow-right';
    case ARROW_UP = 'arrow-up';
    case ARROW_UP_RIGHT = 'arrow-up-right';
    case ARROWS_LEFT_RIGHT = 'arrows-left-right';
    case ATTACH = 'attach';
    case BADGE = 'badge';
    case BARCODE = 'barcode';
    case BELL = 'bell';
    case BELL_SLASH = 'bell-slash';
    case BILLING = 'billing';
    case BOLD = 'bold';
    case BOLT = 'bolt';
    case BOOK = 'book';
    case BOOK_OPEN = 'book-open';
    case BROADCAST = 'broadcast';
    case BUILDING = 'building';
    case CALENDAR = 'calendar';
    case CART = 'cart';
    case CASH_REGISTER = 'cash-register';
    case CHART_BAR = 'chart-bar';
    case CHART_LINE = 'chart-line';
    case CHART_PIE = 'chart-pie';
    case CHECK = 'check';
    case CHEVRON_DOWN = 'chevron-down';
    case CHEVRON_LEFT = 'chevron-left';
    case CHEVRON_RIGHT = 'chevron-right';
    case CHEVRON_UP = 'chevron-up';
    case CHEVRON_UP_DOWN = 'chevron-up-down';
    case CLICK = 'click';
    case CLOCK = 'clock';
    case CLOSE = 'close';
    case CLOUD = 'cloud';
    case CODE = 'code';
    case CODE_BRACKET = 'code-bracket';
    case COG_6_TOOTH = 'cog-6-tooth';
    case COINS = 'coins';
    case COLLAPSE_ALL = 'collapse-all';
    case COMMAND_LINE = 'command-line';
    case COPY = 'copy';
    case CREDIT_CARD = 'credit-card';
    case CUBE = 'cube';
    case DANGER = 'danger';
    case DASHBOARD = 'dashboard';
    case DATABASE = 'database';
    case DESKTOP = 'desktop';
    case DOWNLOAD = 'download';
    case EDIT = 'edit';
    case EMOJI = 'emoji';
    case ENVELOPE = 'envelope';
    case EXPAND_ALL = 'expand-all';
    case EXTERNAL_LINK = 'external-link';
    case EYE = 'eye';
    case EYE_OFF = 'eye-off';
    case FILE_TEXT = 'file-text';
    case FILTER = 'filter';
    case FINGER_PRINT = 'finger-print';
    case FIRE = 'fire';
    case FOLDERS = 'folders';
    case FORWARD = 'forward';
    case GEAR = 'gear';
    case GIFT = 'gift';
    case GLOBE = 'globe';
    case HASH = 'hash';
    case HEART = 'heart';
    case HEART_OUTLINE = 'heart-outline';
    case HISTORY = 'history';
    case HOME = 'home';
    case IMAGE = 'image';
    case INBOX = 'inbox';
    case INFO = 'info';
    case ITALIC = 'italic';
    case KEY = 'key';
    case LAYERS = 'layers';
    case LAYOUT = 'layout';
    case LEGAL = 'legal';
    case LIGHTBULB = 'lightbulb';
    case LINK = 'link';
    case LIST_BULLETS = 'list-bullets';
    case LIST_CHECKS = 'list-checks';
    case LIST_NUMBERS = 'list-numbers';
    case LIVE = 'live';
    case LOCK = 'lock';
    case LOCK_CLOSED = 'lock-closed';
    case LOCK_KEY = 'lock-key';
    case MAP = 'map';
    case MAP_PIN = 'map-pin';
    case MEGAPHONE = 'megaphone';
    case MENU = 'menu';
    case MESSAGE = 'message';
    case MICROPHONE = 'microphone';
    case MINUS = 'minus';
    case MOON = 'moon';
    case MORE = 'more';
    case MORE_VERTICAL = 'more-vertical';
    case MUTE = 'mute';
    case OPEN_SOURCE = 'open-source';
    case PACKAGE = 'package';
    case PAINT_BRUSH = 'paint-brush';
    case PAUSE = 'pause';
    case PERCENT = 'percent';
    case PHONE = 'phone';
    case PLAY = 'play';
    case PLUS = 'plus';
    case PROHIBIT = 'prohibit';
    case PUZZLE_PIECE = 'puzzle-piece';
    case RECEIPT = 'receipt';
    case REFRESH = 'refresh';
    case REPLY = 'reply';
    case ROCKET_LAUNCH = 'rocket-launch';
    case SCAN = 'scan';
    case SEARCH = 'search';
    case SECURITY = 'security';
    case SEND = 'send';
    case SERVER = 'server';
    case SETTINGS = 'settings';
    case SHARE = 'share';
    case SHIELD = 'shield';
    case SHIELD_CHECK = 'shield-check';
    case SHIELD_WARNING = 'shield-warning';
    case SIGN_OUT = 'sign-out';
    case SLIDERS = 'sliders';
    case SORT_ASC = 'sort-asc';
    case SORT_DESC = 'sort-desc';
    case SPARKLES = 'sparkles';
    case SPEAKER = 'speaker';
    case SPEED = 'speed';
    case SQUARES_2X2 = 'squares-2x2';
    case STACK = 'stack';
    case STAR = 'star';
    case STAR_OUTLINE = 'star-outline';
    case STOP = 'stop';
    case STORE = 'store';
    case STRIKETHROUGH = 'strikethrough';
    case SUCCESS = 'success';
    case SUN = 'sun';
    case SWATCH = 'swatch';
    case SYSTEM = 'system';
    case TAG = 'tag';
    case TRASH = 'trash';
    case TREND_UP = 'trend-up';
    case TRUCK = 'truck';
    case UNDERLINE = 'underline';
    case UNDO = 'undo';
    case UNLOCK = 'unlock';
    case UPLOAD = 'upload';
    case USER = 'user';
    case USER_ADD = 'user-add';
    case USER_GROUP = 'user-group';
    case USER_REMOVE = 'user-remove';
    case USERS = 'users';
    case VIDEO = 'video';
    case WARNING = 'warning';
    case WEBHOOK = 'webhook';
    case X_CIRCLE = 'x-circle';
}
