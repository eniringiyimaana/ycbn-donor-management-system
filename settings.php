<?php
/**
 * YCBN DMS - System Settings
 */

require_once __DIR__ . '/includes/header.php';
requirePermission('settings_view');

// Handle Currency Operations
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['currency_action']) && hasPermission('settings_edit')) {
    requireCsrfToken();
    $currencyAction = $_POST['currency_action'] ?? '';
    
    if ($currencyAction === 'add') {
        $code = strtoupper(sanitize($_POST['currency_code'] ?? ''));
        $name = sanitize($_POST['currency_name'] ?? '');
        $symbol = sanitize($_POST['currency_symbol'] ?? '');
        
        if ($code && $name) {
            $currencies = getSetting('currencies', json_encode(getDefaultCurrencies()));
            $currenciesArray = json_decode($currencies, true);
            if (!is_array($currenciesArray)) {
                $currenciesArray = getDefaultCurrencies();
            }
            
            $currenciesArray[$code] = [
                'name' => $name,
                'symbol' => $symbol ?: $code
            ];
            
            updateSetting('currencies', json_encode($currenciesArray));
            setFlash('success', "Currency $code added successfully");
        } else {
            setFlash('error', 'Please enter both currency code and name');
        }
        redirect(APP_URL . '/settings.php?tab=currencies');
    }
    
    if ($currencyAction === 'delete' && !empty($_POST['currency_code'])) {
        $code = strtoupper(sanitize($_POST['currency_code'] ?? ''));
        $defaultCurrencies = ['USD', 'UGX', 'GHS', 'EUR', 'GBP'];
        if (in_array($code, $defaultCurrencies)) {
            setFlash('error', "Cannot delete default currency: $code");
        } else {
            $currencies = getSetting('currencies', json_encode(getDefaultCurrencies()));
            $currenciesArray = json_decode($currencies, true);
            if (is_array($currenciesArray) && isset($currenciesArray[$code])) {
                unset($currenciesArray[$code]);
                updateSetting('currencies', json_encode($currenciesArray));
                
                $defaultCurrency = getSetting('default_currency', 'USD');
                if ($defaultCurrency === $code) {
                    updateSetting('default_currency', 'USD');
                }
                setFlash('success', "Currency $code deleted successfully");
            }
        }
        redirect(APP_URL . '/settings.php?tab=currencies');
    }
    
    if ($currencyAction === 'set_default') {
        $code = strtoupper(sanitize($_POST['currency_code'] ?? ''));
        if ($code) {
            $currencies = getSetting('currencies', json_encode(getDefaultCurrencies()));
            $currenciesArray = json_decode($currencies, true);
            if (is_array($currenciesArray) && isset($currenciesArray[$code])) {
                updateSetting('default_currency', $code);
                setFlash('success', "Default currency set to $code");
            } else {
                setFlash('error', "Currency $code not found");
            }
        }
        redirect(APP_URL . '/settings.php?tab=currencies');
    }
}

// Handle regular settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['currency_action']) && hasPermission('settings_edit')) {
    requireCsrfToken();
    $updated = 0;
    
    // First, check if default_currency is in the POST data
    if (isset($_POST['setting_default_currency'])) {
        // Save default_currency directly
        $defaultCurrency = sanitize($_POST['setting_default_currency']);
        if ($defaultCurrency) {
            updateSetting('default_currency', $defaultCurrency);
            $updated++;
        }
    }
    
    // Process other settings
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'setting_') === 0) {
            $settingKey = substr($key, 8);
            // Skip default_currency as we already handled it
            if ($settingKey !== 'default_currency') {
                if (updateSetting($settingKey, $value)) $updated++;
            }
        }
    }
    
    require_once __DIR__ . '/includes/audit.php';
    logAction(currentUserId(), 'settings_change', 'settings', null, null, ['updated_count' => $updated]);
    setFlash('success', "$updated settings updated successfully");
    redirect(APP_URL . '/settings.php?tab=' . sanitize($_GET['tab'] ?? 'organization'));
}

$activeTab = sanitize($_GET['tab'] ?? 'organization');
$settings = Database::select("SELECT * FROM settings ORDER BY setting_group, setting_key");
$grouped = [];
foreach ($settings as $s) { 
    $grouped[$s['setting_group']][] = $s; 
}

// Get current theme
$currentTheme = getSetting('app_theme', 'dark');

// Get currencies
$currenciesData = getSetting('currencies', json_encode(getDefaultCurrencies()));
$currencies = json_decode($currenciesData, true);
if (!is_array($currencies)) {
    $currencies = getDefaultCurrencies();
}
$defaultCurrency = getSetting('default_currency', 'USD');

$pageTitle = 'Settings';
require_once __DIR__ . '/includes/page-start.php';
?>

<style>
.currency-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
}
.currency-badge-default {
    background: rgba(197,160,89,0.15);
    color: var(--gold-primary);
}
.currency-badge-custom {
    background: rgba(96,165,250,0.15);
    color: var(--info);
}
.currency-symbol {
    font-family: var(--font-mono);
    font-size: 14px;
    font-weight: 600;
    color: var(--text-primary);
}
</style>

<div class="row g-4">
    <div class="col-lg-3">
        <div class="nav flex-column nav-pills gap-1" role="tablist">
            <button class="nav-link <?= $activeTab==='organization'?'active':'' ?>" onclick="location.href='settings.php?tab=organization'" style="text-align:left;color:<?= $activeTab==='organization'?'var(--gold-primary)':'var(--text-secondary)' ?>;">
                <i class="bi bi-building me-2"></i>Organization
            </button>
            <button class="nav-link <?= $activeTab==='financial'?'active':'' ?>" onclick="location.href='settings.php?tab=financial'" style="text-align:left;color:<?= $activeTab==='financial'?'var(--gold-primary)':'var(--text-secondary)' ?>;">
                <i class="bi bi-currency-dollar me-2"></i>Financial
            </button>
            <button class="nav-link <?= $activeTab==='currencies'?'active':'' ?>" onclick="location.href='settings.php?tab=currencies'" style="text-align:left;color:<?= $activeTab==='currencies'?'var(--gold-primary)':'var(--text-secondary)' ?>;">
                <i class="bi bi-cash-stack me-2"></i>Currencies
            </button>
            <button class="nav-link <?= $activeTab==='email'?'active':'' ?>" onclick="location.href='settings.php?tab=email'" style="text-align:left;color:<?= $activeTab==='email'?'var(--gold-primary)':'var(--text-secondary)' ?>;">
                <i class="bi bi-envelope me-2"></i>Email
            </button>
            <button class="nav-link <?= $activeTab==='security'?'active':'' ?>" onclick="location.href='settings.php?tab=security'" style="text-align:left;color:<?= $activeTab==='security'?'var(--gold-primary)':'var(--text-secondary)' ?>;">
                <i class="bi bi-shield-lock me-2"></i>Security
            </button>
            <button class="nav-link <?= $activeTab==='appearance'?'active':'' ?>" onclick="location.href='settings.php?tab=appearance'" style="text-align:left;color:<?= $activeTab==='appearance'?'var(--gold-primary)':'var(--text-secondary)' ?>;">
                <i class="bi bi-palette me-2"></i>Appearance
            </button>
        </div>
    </div>
    <div class="col-lg-9">
        <?php if ($activeTab === 'currencies'): ?>
            <!-- Currency Management -->
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Currency Management</h5>
                    <p style="color:var(--text-muted);font-size:13px;">Manage currencies used across the system.</p>
                    
                    <div class="bg-secondary bg-opacity-10 p-3 rounded mb-4">
                        <h6 class="mb-2">Add New Currency</h6>
                        <form method="POST" class="row g-3 align-items-end">
                            <?= csrfField() ?>
                            <input type="hidden" name="currency_action" value="add">
                            <div class="col-md-3">
                                <label class="form-label">Currency Code *</label>
                                <input type="text" name="currency_code" class="form-control" placeholder="e.g., UGX" required maxlength="3" style="text-transform:uppercase;">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Currency Name *</label>
                                <input type="text" name="currency_name" class="form-control" placeholder="e.g., Ugandan Shilling" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Symbol (Optional)</label>
                                <input type="text" name="currency_symbol" class="form-control" placeholder="e.g., USh">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-plus-lg me-1"></i>Add</button>
                            </div>
                        </form>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Name</th>
                                    <th>Symbol</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $defaultCurrencies = ['USD', 'UGX', 'GHS', 'EUR', 'GBP', 'NGN', 'KES', 'TZS'];
                                foreach ($currencies as $code => $data): 
                                    $isDefault = in_array($code, $defaultCurrencies);
                                    $isActiveDefault = $code === $defaultCurrency;
                                ?>
                                <tr>
                                    <td><strong><?= e($code) ?></strong></td>
                                    <td><?= e($data['name'] ?? $code) ?></td>
                                    <td><span class="currency-symbol"><?= e($data['symbol'] ?? $code) ?></span></td>
                                    <td>
                                        <?php if ($isActiveDefault): ?>
                                            <span class="currency-badge currency-badge-default"><i class="bi bi-check-circle me-1"></i>Default</span>
                                        <?php endif; ?>
                                        <?php if ($isDefault): ?>
                                            <span class="currency-badge currency-badge-custom ms-1">System</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <?php if (!$isActiveDefault): ?>
                                            <form method="POST" class="d-inline">
                                                <?= csrfField() ?>
                                                <input type="hidden" name="currency_action" value="set_default">
                                                <input type="hidden" name="currency_code" value="<?= e($code) ?>">
                                                <button type="submit" class="btn-icon" title="Set as default" style="color:var(--gold-primary)">
                                                    <i class="bi bi-star"></i>
                                                </button>
                                            </form>
                                            <?php endif; ?>
                                            <?php if (!$isDefault): ?>
                                            <form method="POST" class="d-inline" onsubmit="return confirm('Delete currency <?= e($code) ?>?');">
                                                <?= csrfField() ?>
                                                <input type="hidden" name="currency_action" value="delete">
                                                <input type="hidden" name="currency_code" value="<?= e($code) ?>">
                                                <button type="submit" class="btn-icon" title="Delete" style="color:var(--danger)">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-3 text-muted small">
                        <i class="bi bi-info-circle me-1"></i>
                        <strong>Note:</strong> System currencies (USD, UGX, GHS, EUR, GBP, NGN, KES, TZS) cannot be deleted.
                    </div>
                </div>
            </div>
        <?php elseif ($activeTab === 'appearance'): ?>
            <!-- Appearance Settings -->
            <form method="POST" class="needs-validation" novalidate>
                <?= csrfField() ?>
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Appearance Settings</h5>
                        <div class="row g-3 mt-2">
                            <div class="col-md-12">
                                <label class="form-label">Theme Mode</label>
                                <select name="setting_app_theme" class="form-select" id="themeSelector">
                                    <option value="dark" <?= $currentTheme === 'dark' ? 'selected' : '' ?>>Dark</option>
                                    <option value="light" <?= $currentTheme === 'light' ? 'selected' : '' ?>>Light</option>
                                    <option value="system" <?= $currentTheme === 'system' ? 'selected' : '' ?>>System Default</option>
                                </select>
                                <small class="text-muted d-block mt-1">Choose your preferred theme.</small>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Accent Color</label>
                                <select name="setting_app_accent" class="form-select">
                                    <option value="gold" <?= getSetting('app_accent', 'gold') === 'gold' ? 'selected' : '' ?>>Gold (Default)</option>
                                    <option value="blue" <?= getSetting('app_accent', 'gold') === 'blue' ? 'selected' : '' ?>>Blue</option>
                                    <option value="green" <?= getSetting('app_accent', 'gold') === 'green' ? 'selected' : '' ?>>Green</option>
                                    <option value="purple" <?= getSetting('app_accent', 'gold') === 'purple' ? 'selected' : '' ?>>Purple</option>
                                    <option value="red" <?= getSetting('app_accent', 'gold') === 'red' ? 'selected' : '' ?>>Red</option>
                                    <option value="orange" <?= getSetting('app_accent', 'gold') === 'orange' ? 'selected' : '' ?>>Orange</option>
                                </select>
                                <small class="text-muted d-block mt-1">Choose your preferred accent color.</small>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Sidebar Style</label>
                                <select name="setting_sidebar_style" class="form-select">
                                    <option value="default" <?= getSetting('sidebar_style', 'default') === 'default' ? 'selected' : '' ?>>Default</option>
                                    <option value="compact" <?= getSetting('sidebar_style', 'default') === 'compact' ? 'selected' : '' ?>>Compact</option>
                                    <option value="expanded" <?= getSetting('sidebar_style', 'default') === 'expanded' ? 'selected' : '' ?>>Expanded</option>
                                </select>
                                <small class="text-muted d-block mt-1">Choose the sidebar appearance.</small>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-2"></i>Save Appearance Settings
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        <?php elseif ($activeTab === 'financial'): ?>
            <!-- Financial Settings -->
            <form method="POST" class="needs-validation" novalidate>
                <?= csrfField() ?>
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Financial Settings</h5>
                        <div class="row g-3 mt-2">
                            <!-- Default Currency -->
                            <div class="col-md-6">
                                <label class="form-label">Default Currency</label>
                                <select name="setting_default_currency" class="form-select">
                                    <?php foreach ($currencies as $code => $data): ?>
                                        <option value="<?= e($code) ?>" <?= $defaultCurrency === $code ? 'selected' : '' ?>>
                                            <?= e($code) ?> - <?= e($data['name'] ?? $code) ?> (<?= e($data['symbol'] ?? $code) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="text-muted d-block mt-1">Select the default currency for all financial transactions.</small>
                            </div>
                            
                            <!-- Currency Symbol Position -->
                            <div class="col-md-6">
                                <label class="form-label">Currency Symbol Position</label>
                                <select name="setting_currency_symbol_position" class="form-select">
                                    <option value="before" <?= getSetting('currency_symbol_position', 'before') === 'before' ? 'selected' : '' ?>>Before (e.g., $100)</option>
                                    <option value="after" <?= getSetting('currency_symbol_position', 'before') === 'after' ? 'selected' : '' ?>>After (e.g., 100$)</option>
                                </select>
                                <small class="text-muted d-block mt-1">Choose whether the currency symbol appears before or after the amount.</small>
                            </div>
                            
                            <!-- Thousand Separator -->
                            <div class="col-md-6">
                                <label class="form-label">Thousand Separator</label>
                                <select name="setting_thousand_separator" class="form-select">
                                    <option value="," <?= getSetting('thousand_separator', ',') === ',' ? 'selected' : '' ?>>Comma (1,000)</option>
                                    <option value="." <?= getSetting('thousand_separator', ',') === '.' ? 'selected' : '' ?>>Period (1.000)</option>
                                    <option value=" " <?= getSetting('thousand_separator', ',') === ' ' ? 'selected' : '' ?>>Space (1 000)</option>
                                </select>
                                <small class="text-muted d-block mt-1">Choose the character used as thousand separator.</small>
                            </div>
                            
                            <!-- Decimal Separator -->
                            <div class="col-md-6">
                                <label class="form-label">Decimal Separator</label>
                                <select name="setting_decimal_separator" class="form-select">
                                    <option value="." <?= getSetting('decimal_separator', '.') === '.' ? 'selected' : '' ?>>Period (100.00)</option>
                                    <option value="," <?= getSetting('decimal_separator', '.') === ',' ? 'selected' : '' ?>>Comma (100,00)</option>
                                </select>
                                <small class="text-muted d-block mt-1">Choose the character used as decimal separator.</small>
                            </div>
                            
                            <!-- Financial Year Start -->
                            <div class="col-md-6">
                                <label class="form-label">Financial Year Start</label>
                                <select name="setting_financial_year_start" class="form-select">
                                    <option value="january" <?= getSetting('financial_year_start', 'january') === 'january' ? 'selected' : '' ?>>January</option>
                                    <option value="april" <?= getSetting('financial_year_start', 'january') === 'april' ? 'selected' : '' ?>>April</option>
                                    <option value="july" <?= getSetting('financial_year_start', 'january') === 'july' ? 'selected' : '' ?>>July</option>
                                    <option value="october" <?= getSetting('financial_year_start', 'january') === 'october' ? 'selected' : '' ?>>October</option>
                                </select>
                                <small class="text-muted d-block mt-1">Choose when your financial year starts.</small>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-2"></i>Save Financial Settings
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        <?php else: ?>
            <!-- Other Settings -->
            <form method="POST" class="needs-validation" novalidate>
                <?= csrfField() ?>
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title text-capitalize"><?= e($activeTab) ?> Settings</h5>
                        <div class="row g-3 mt-2">
                            <?php foreach ($grouped[$activeTab] ?? [] as $setting): ?>
                            <div class="col-md-<?= $setting['setting_type']==='textarea'?'12':'6' ?>">
                                <label class="form-label"><?= e($setting['setting_label'] ?? $setting['setting_key']) ?></label>
                                <?php if ($setting['setting_type'] === 'textarea'): ?>
                                    <textarea name="setting_<?= e($setting['setting_key']) ?>" class="form-control" rows="3"><?= e($setting['setting_value'] ?? '') ?></textarea>
                                <?php elseif ($setting['setting_type'] === 'select' && $setting['setting_options']): 
                                    $options = json_decode($setting['setting_options'], true) ?? []; ?>
                                    <select name="setting_<?= e($setting['setting_key']) ?>" class="form-select">
                                        <?php foreach ($options as $opt): ?>
                                            <option value="<?= e($opt) ?>" <?= ($setting['setting_value']??'')===$opt?'selected':'' ?>>
                                                <?= e(ucfirst($opt)) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                <?php elseif ($setting['setting_type'] === 'boolean'): ?>
                                    <select name="setting_<?= e($setting['setting_key']) ?>" class="form-select">
                                        <option value="1" <?= ($setting['setting_value']??'')==='1'?'selected':'' ?>>Yes</option>
                                        <option value="0" <?= ($setting['setting_value']??'')==='0'?'selected':'' ?>>No</option>
                                    </select>
                                <?php elseif ($setting['setting_type'] === 'password'): ?>
                                    <input type="password" name="setting_<?= e($setting['setting_key']) ?>" class="form-control" value="<?= e($setting['setting_value'] ?? '') ?>" placeholder="Enter password">
                                <?php else: ?>
                                    <input type="<?= $setting['setting_type']==='number'?'number':'text' ?>" 
                                           name="setting_<?= e($setting['setting_key']) ?>" 
                                           class="form-control" 
                                           value="<?= e($setting['setting_value'] ?? '') ?>" 
                                           <?= $setting['setting_type']==='number'?'step="1"':'' ?>>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php if (hasPermission('settings_edit') && !empty($grouped[$activeTab] ?? [])): ?>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-2"></i>Save Settings
                            </button>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>

<!-- Live Theme Preview Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const themeSelector = document.getElementById('themeSelector');
    if (themeSelector) {
        themeSelector.addEventListener('change', function() {
            const theme = this.value;
            document.documentElement.setAttribute('data-theme', theme);
            localStorage.setItem('app_theme', theme);
            if (typeof showToast === 'function') {
                showToast('info', 'Theme preview: ' + theme.charAt(0).toUpperCase() + theme.slice(1));
            }
        });
    }
});
</script>

<?php require_once __DIR__ . '/includes/page-end.php'; ?>