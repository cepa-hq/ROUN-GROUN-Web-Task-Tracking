# Roun Groun · PT Sir

PT Sir is the friendly Indian school sports coach who counts the first wobbly rep. He greets the visitor at eye level with an open hand, a small upward smile and a curled moustache. The tracksuit is the master character. The five outfits are changes of wardrobe on the same body.

## Construction at any size

Measure from the underside of the trainers to the **bare crown**, with both feet planted. Call this height H. One drawing unit is H / 100. The master is 40 cm tall to the crown, so one unit is 4 mm. For a 25 cm figurine it is 2.5 mm. For a 500 px front drawing it is 5 px. The feather and hat sit above H. Leave space for them when framing the character.

Use the level orthographic [construction sheet](review/construction-sheet.png) for tracing and the [angle sheet](review/turnarounds.jpg) for rotation. The photographic portraits in [references](references/) establish personality, costume and materials. These numbers are the new 3D construction specification, chosen by interpreting those portraits. They are not measurements of an existing physical puppet.

| Landmark | Height in drawing units |
| --- | ---: |
| Sole, ankle, knee, hip joint | 0, 6.32, 19.27, 31.70 |
| Pelvis, spine, upper chest pivots | 28.07, 39.21, 51.21 |
| Shoulder, neck, head pivots | 55.41, 58.62, 62.97 |
| Chin, eye centres, bare crown | 57.54, 82.79, 100 |
| Beret binding, crown of felt, plume tip | 90.97–93.11, about 103, about 110 |

Trace the torso from both the front and the side before placing the arms. At the chest the tracksuit master measures **31.60 units across × 25.48 deep**, at the belly **34.19 × 30.42**, and at the seat **35.06 × 29.28**. These garment cross-sections set the drawing targets at any scale. Round the belly forward, carry the seat behind the hip and taper the fuller calves into the ankles. Follow the back curve continuously from the sides. Use the [front, profile and rear comparison](review/before-after.jpg) to check the silhouette.

For a precise reconstruction, use the base sections in [build.py](source/build.py) with the shared shape mapping in [sculpt.py](source/sculpt.py). In Blender, +Z is up and the face points toward −Y. The wearer's right hand is on the viewer's left in a front view.

## Colour, finish and insignia

These are base material colours in sRGB. Lighting and colour management determine the final pixels. Use a neutral light reference when compositing into footage.

| Part | Colour | Finish |
| --- | --- | --- |
| Tracksuit | wine #873F49, cuffs #713440 | Smooth satin with broad highlights and ivory piping |
| Face and hands | warm cream #F7DFC2 | Smooth puppet surface with soft highlights |
| Moustache / eyes | #472C25 / #33251F | Soft moustache, glossier oval eyes |
| Beret and plume | forest #304C3B, crimson #BE3342 | Felt cap and slender feather barbs |
| Badge | brass #D6AA58 | Polished solid disc with a darker recessed floor; original lowercase wordmark split into two lines. Brass laurel leaves frame the disc. |
| Footwear and trim | ivory #F6EEDA, champagne #EEE1C4 | Rounded trainers, matte rubber sole and visible laces |
| Rainwear and camp | marigold #DEA934, olive #5C6346 | Rain shell and boots; checked cloth, knitwear and walking boots for camp |

Retain the small RG chest embroidery. The cap spells **roun** over **groun**. The vector contours used to cut the brass derive from the supplied website wordmark. The Instagram profile artwork was not independently verified. Rumi and Tuck are separate concepts.

## Wardrobe continuity

| File suffix | Outfit | Character details |
| --- | --- | --- |
| tracksuit | Wine track jacket and shorts, cream piping, striped socks, trainers | Green beret, engraved brass and plume, hanging whistle |
| presenter | Wine blazer with lapels, ivory shirt, champagne-coloured tie, charcoal trousers, loafers | Beret and handheld presentation pointer |
| sports-day | Cream knit vest with varsity V, blue polo, wine shorts, striped crew socks | Beret, neck whistle and stopwatch |
| cricket | Cricket whites with wine trim and cream trainers | Broad sunhat and seamed red practice ball |
| monsoon | Marigold toggle raincoat, wine trousers and rubber boots | Lined hood with a finished back seam |
| camp | Wine checked overshirt, ochre jumper, olive trousers and boots | Pom-pom beanie and lantern |

The reference photos primarily establish front and three-quarter views. The 3D model establishes the back of the head, jacket yokes, hood seam, hat profiles, prop backs and shoe heels. Review them in the turnaround before appointing them as final brand standards.
