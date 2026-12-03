TreadX ADMIN PANEL - ADMIN ONLY

1. Do NOT replace your existing TreadX folder.
2. Extract this ZIP.
3. Copy ONLY the "admin" folder into your existing:
   C:\xampp\htdocs\projects\TreadX\

You should then have:
TreadX\admin\login.php
TreadX\admin\setup.php
TreadX\admin\index.php
...

4. Keep your existing config.php, assets, database and user pages unchanged.
5. Open:
   http://localhost/projects/TreadX/admin/setup.php

6. Create your admin account.
7. Then use:
   http://localhost/projects/TreadX/admin/login.php

The setup creates only one new MySQL table:
   admins

It does not recreate or delete your existing TreadX tables.

Admin authentication uses PHP password_hash/password_verify and a separate admin session.
