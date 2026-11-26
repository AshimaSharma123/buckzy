# Homepage responsive layout (implemented)

Desktop (1440px) is built from Figma. The layouts below are implemented in assets/css/home.css (no Figma frames exist for them). Breakpoints used: 1280 / 1024 / 768 (fluid desktop 1280-1439, tablet 768-1023, mobile below 768). Choices made: hex graphic kept on small screens (centred under the text), static chips kept, industries map hidden below 1024px, tiles keep Figma order when stacked.

| Section | Proposal | Needs your decision |
|---|---|---|
| Hero | Below ~1100px stack text over the graphic; scale the hex graphic to the container width; heading 48px -> 36px -> 30px. | Hide or keep the hex graphic on small screens? Static chips: keep or hide? |
| Payments network card | Rows full width; map moves below the rows; card height auto. | Keep the card chip? |
| Product tiles | 3-up -> 2-up -> 1-up; illustration below the text, scaled to tile width. | Order of tiles when stacked. |
| API / Portal | Cards stack in one column; screenshot scales to the card width. | - |
| Industries | 3 columns -> 2 -> 1; large vector hidden below ~1100px. | Hide the vector or keep it as a faded background? |
| Headings | 40px -> 32px -> 28px, tracking kept at -0.05em. | Confirm scale. |
| CTA / stats | Existing Stage 1 fallback unchanged. | - |
| Breakpoints | Proposed 1100 / 768 / 480. | Approve or give your own. |
