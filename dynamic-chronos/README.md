# Dynamic Chronos for Vinyl & Vine

## Shortcode Attributes
- `type`: Either `date` (default) or `season`.
- `format`: Any valid PHP date character (Y, m, d, F, l, etc.).
- `offset`: Uses PHP `strtotime` logic. Examples: `+3 days`, `next Friday`, `first day of next month`.

## Examples
1. **The [Current Year] Collection**
   `The [chronos] Collection` -> The 2026 Collection

2. **Order by [Date] for Delivery**
   `Order by [chronos offset="+2 days" format="l"]` -> Order by Wednesday

3. **Seasonal Headline**
   `The [chronos type="season"] is here!` -> The Winter Refresh is here!