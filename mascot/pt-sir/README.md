# PT Sir · Blender character kit

Open **[the tracksuit master](models/pt-sir-tracksuit.blend)** in Blender 4.3.2 or compatible later Blender. Each of the [five wardrobe models](models/) is a standalone native file with its own full geometry, materials, studio, camera and identically named FK skeleton. The source has no external texture dependency. The kit is ready for posing, animation and 360° design review.

- [Previous and revised silhouettes](review/before-after.jpg) and [measured chest, belly and seat sections](review/silhouette-measurements.json)
- [Construction sheet](review/construction-sheet.png) and [drawing measurements](BRAND.md)
- [Six models together](review/wardrobe.jpg), [48-view review](review/turnarounds.jpg) and [master camera orbit](review/master-turntable.mp4)
- [Verification and design decisions](VERIFICATION.md) and [machine-readable measurements](review/checks.json)

## Animate the puppet

1. Open a model and press Space. Its active 48-frame greeting plays at 24 fps. Frame 1 is the authored greeting stance, with the wearer's right hand raised. The **only keyed channel** is the local Z rotation on `Hand.R`.
2. To pose, select **PT Sir | FK controls** in collection 01, enter Pose Mode and enable Viewport Overlays. Enable Armature > Viewport Display > In Front if needed to select bones through the clothes.
3. Rotate the named clavicle, upper arm, forearm, hand, thigh, shin and foot controls. Use the neck and head independently. For a blink, select Eye.L or Eye.R and animate its **Blink** shape key between 0 and 1. The mascot has a fixed smile and mitten-style fingers.
4. Duplicate the greeting action in the Action Editor before authoring another performance. Bone names and rest transforms match between outfits, so an action can be appended from another file. For world motion, key Root; to resize, scale the entire armature uniformly in Object Mode.
5. Headwear and handheld items have their own collections. Hide or isolate a collection in the Outliner. Props follow the left hand. The default cycle deliberately gives the right wrist an independent motion. Camera and lights are in collection 06.

## Rebuild and check

Use the commands from this directory. Models open without running scripts. Blender runs the build and checks. The optional review sheets use system Python with Pillow, and the orbit movie uses FFmpeg. The cut badge source is a compact contour file shipped alongside the generator.

```sh
blender -b --python-exit-code 1 -P source/build.py
blender -b -t 8 --python-exit-code 1 -P source/verify.py
python source/plates.py
python source/drawing.py
blender -b -t 8 --python-exit-code 1 -P source/turntable.py
```

To rebuild only one variant, append `-- monsoon` (or another suffix) to the build command. Validation creates individual PNG frames under `review/frames/`; the combined sheets are the versioned review output. Save edited production scenes under a new filename before rerunning the generator, which replaces its six model outputs.

## Scope

This is an editable, multipart, stylized FK puppet. Clothes have blended joint weights. The build includes a wrist action and eye blinks. Speech, facial visemes, individually articulated fingers, foot IK and cloth simulation are outside this revision. A later web-export pass can set model budgets and test GLB materials in the site's viewer. Website integration is a separate task.
