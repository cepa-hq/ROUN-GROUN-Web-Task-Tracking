# PT Sir verification record · RG-130

Blender 4.3.2 reopened all six saved native files in a clean background process. The tests operate on the files an animator receives. The [per-file measurements](review/checks.json) include the SHA-256 digest for each model.

## Pass 1 · Structure and scale

- Checked every model mesh for finite evaluated coordinates, valid vertex data, named materials, an armature parent and normalized weights. All six skeletons have 20 bones.
- The head mesh reaches 0.400 m at the bare crown and 0.248 m at the chin. The footwear sits on the ground plane to within the modeled sole bevel. Doubling the rig's uniform scale doubled the evaluated head coordinates in all files.
- Independently reopened files have zero missing external file paths. Materials, lettering geometry and shape keys travel with each native file.

## Pass 2 · Animation isolation and articulation

- Compared the world-space coordinates of every evaluated mesh vertex at frame 1 against frames 7, 15, 23, 31, 40 and 48 of the greeting.
- Across all six outfits, the right palm moved by up to **7.30 mm** at master scale. The largest measured displacement of a mesh outside the right hand was **0.00 mm**. This specifically guards against the earlier cheek-moving defect in the website prototype.
- Independently posed the left forearm 25°, right knee 30°, head 15°, and one eye blink at full strength. Verified that the intended geometry moved while unrelated controls stayed fixed. Reset poses before rendering.

## Pass 3 · Turnaround and costume review

- Rendered each saved model at 0°, 45°, 90°, 135°, 180°, 225°, 270° and 315° to review fronts, both profiles, backs and intermediate views. [48 renders](review/turnarounds.jpg).
- The initial back render exposed raincoat lining breaking through the rear shell. The lining now tapers inside the outer shell and the rear seam is visible. A later front inspection showed portions of the presenter's tie disappearing into the jacket. Shirt, tie and lapels now follow the actual curved garment surface. The check sequence was rerun after the corrections.
- Rendered a separate 96-frame camera orbit from the master .blend. [Full revolution](review/master-turntable.mp4).
- The armature is an FK puppet with multipart construction and a fixed smile. These checks cover the supplied action, sample body poses and all listed camera angles. Extreme poses, speaking performances, garment simulation and real-time browser rendering require their own animation or export pass.

## Delivery and coordination

All mascot files live under `mascot/pt-sir/` on the task branch for [RG-130](https://github.com/cepa-hq/ROUN-GROUN-Web-Task-Tracking/issues/130). The issue tracks the PR and verified commit. This revision is for review before website integration.
