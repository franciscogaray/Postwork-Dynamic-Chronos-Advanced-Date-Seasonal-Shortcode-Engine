<?php
if (!defined('ABSPATH')) exit;

add_action('admin_menu', 'chronos_add_menu');

function chronos_add_menu() {
    add_menu_page(
        'Dynamic Chronos',
        'Chronos Settings',
        'manage_options',
        'chronos-settings',
        'chronos_settings_page',
        'dashicons-calendar-alt'
    );
}

function chronos_settings_page() {
    // Save Logic
    if (isset($_POST['save_seasons'])) {
        update_option('chronos_seasons', $_POST['seasons']);
        echo '<div class="updated"><p>Seasons Saved!</p></div>';
    }

    $seasons = get_option('chronos_seasons', array());
    ?>
    <div class="wrap">
        <h1>Dynamic Chronos Settings</h1>
        
        <h2 class="nav-tab-wrapper">
            <a href="#tab-seasons" class="nav-tab nav-tab-active">Custom Seasons</a>
            <a href="#tab-help" class="nav-tab">Help & Syntax</a>
        </h2>

        <div id="seasons-section" style="margin-top:20px;">
            <form method="post">
                <table class="widefat">
                    <thead>
                        <tr>
                            <th>Season Name (e.g., Winter Refresh)</th>
                            <th>Start Date (MM-DD)</th>
                            <th>End Date (MM-DD)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php for($i=0; $i<3; $i++): ?>
                        <tr>
                            <td><input type="text" name="seasons[<?php echo $i; ?>][name]" value="<?php echo esc_attr($seasons[$i]['name'] ?? ''); ?>" /></td>
                            <td><input type="text" name="seasons[<?php echo $i; ?>][start]" value="<?php echo esc_attr($seasons[$i]['start'] ?? ''); ?>" placeholder="03-20" /></td>
                            <td><input type="text" name="seasons[<?php echo $i; ?>][end]" value="<?php echo esc_attr($seasons[$i]['end'] ?? ''); ?>" placeholder="06-21" /></td>
                        </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>
                <p><input type="submit" name="save_seasons" class="button-primary" value="Save Settings"></p>
            </form>
        </div>

        <div id="help-section" style="display:none; margin-top:20px; background:#fff; padding:20px; border:1px solid #ccd0d4;">
            <h3>Shortcode Usage Guide</h3>
            <p><strong>Current Year:</strong> <code>[chronos]</code></p>
            <p><strong>Specific Format:</strong> <code>[chronos format="F jS, Y"]</code> (e.g., January 1st, 2026)</p>
            <p><strong>Shipping Deadline (3 days away):</strong> <code>[chronos offset="+3 days" format="l, F jS"]</code></p>
            <p><strong>Current Season Name:</strong> <code>[chronos type="season"]</code></p>
        </div>
    </div>

    <script>
        // Simple tab toggling
        document.querySelectorAll('.nav-tab').forEach(tab => {
            tab.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelectorAll('.nav-tab').forEach(t => t.classList.remove('nav-tab-active'));
                this.classList.add('nav-tab-active');
                if(this.getAttribute('href') === '#tab-help') {
                    document.getElementById('help-section').style.display = 'block';
                    document.getElementById('seasons-section').style.display = 'none';
                } else {
                    document.getElementById('help-section').style.display = 'none';
                    document.getElementById('seasons-section').style.display = 'block';
                }
            });
        });
    </script>
    <?php
}