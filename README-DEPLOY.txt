DEPLOY NOTES
1. Upload everything inside htdocs/ to your server (overwrite). api.json is unchanged.
2. Admin panel: https://your-site/admin/   password: Ksp@5576  (stored as bcrypt hash in includes/secrets.php)
   - /admin/visits.php   = visitor dashboard (old /visit.php dashboard moved here)
   - /admin/tag-updater.php = Amazon tag updater
   /visit.php is now ONLY the public tracking beacon (keep it).
3. Delete from the server the old files: amazon_tag_updater.php, amazon-deal-finder-old.php, and root PNGs
   discounted-products.png / discounted_products.png / discountedproducts.png (moved to images/originals/, 12 MB; you can delete that folder).
4. Change password: php -r 'echo password_hash("NEW", PASSWORD_BCRYPT);' -> paste into includes/secrets.php (ADMIN_PASS_HASH).
5. Colors: edit the :root variables at the top of assets/theme.css. After CSS edits bump ASSET_V in includes/config.php.
6. SECURITY: get.php lets anyone insert deals into your DB (no auth) and your MySQL password is in includes/secrets.php,
   get.php and amazon_updater.php. Change the DB password, and add a secret key check to get.php.

7. delete.php: api.json + MySQL deals table ki safai (har ~30 min, hit par khud). Rules (delete.php ke upar ke const):
   - discount < 30%                                         -> delete
   - peak se 10 point gir gaya: bacha >= 40% rakho, < 40% delete
   - discount kabhi nahi aaya + 20 din purani / 20 din se update nahi -> delete
   amazon_updater.php: deals table ki id ASC (pehle insert hui pehle), phir api.json ki sabse purani update wali; ek run me max 30 deals,
   run ke beech 180 sec. Block par cooldown 30m -> 6h tak badhta hai. Status: /admin/updater-status.php
