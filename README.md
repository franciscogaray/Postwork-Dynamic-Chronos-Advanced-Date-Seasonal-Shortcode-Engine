# Dynamic Chronos: Advanced Date & Seasonal Shortcode Engine

Dynamic Chronos is a high-performance WordPress plugin developed for Vinyl & Vine to automate time-sensitive marketing copy. This engine eliminates manual updates for landing pages by dynamically rendering years, dates, and custom seasonal strings.

## Installation
1. Download the `dynamic-chronos.zip` file.
2. Log in to your WordPress Admin dashboard.
3. Navigate to **Plugins > Add New > Upload Plugin**.
4. Select the ZIP file and click **Install Now**.
5. Click **Activate Plugin**.
6. Access the settings via the **Chronos Settings** menu in the sidebar to configure your custom seasons.

## Shortcode Syntax
The primary shortcode is `[chronos]`. You can modify its output using the following attributes:

### Attributes
- **`type`**: Determines what the engine returns.
    - `date` (Default): Returns a formatted date string.
    - `season`: Returns a custom string defined in the settings based on the current date.
- **`format`**: Accepts standard PHP date format characters (e.g., `Y`, `m`, `d`, `F`, `l`). Defaults to `Y` (Current Year).
- **`offset`**: Facilitates "Date Math" to show future or past dates relative to the current time.

---

## Date Math & Offset Examples
Use the `offset` attribute to create urgency in marketing copy by calculating dates dynamically.

| Requirement | Shortcode Example | Expected Output (Sample) |
| :--- | :--- | :--- |
| **Current Year** | `[chronos]` | 2026 |
| **Current Month** | `[chronos format="F"]` | February |
| **Order in 3 Days** | `[chronos offset="+3 days" format="l, F jS"]` | Thursday, February 12th |
| **Next Monday** | `[chronos offset="next Monday" format="M d"]` | Feb 16 |
| **Delivery Deadline** | `[chronos offset="+24 hours" format="H:i"]` | 14:30 |

---

## Seasonal Logic
To use seasonal names (e.g., "The Winter Refresh"), ensure you have defined the date ranges in the **Chronos Settings** page.

**Usage:**
`[chronos type="season"]`

If the current date falls within a range defined in the admin panel (e.g., 12-01 to 02-28), the shortcode will display the specific name assigned to that season. If no season matches, it defaults to "Year-Round Collection."

## Developer Notes
- **Security:** All outputs are passed through `esc_html()` to prevent XSS.
- **Performance:** The plugin uses the native WordPress Shortcode API and has a near-zero impact on page load speeds.
- **Formatting:** For a full list of format characters (like `S` for date suffixes), refer to the official PHP `date()` documentation.
