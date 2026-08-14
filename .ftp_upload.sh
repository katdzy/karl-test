#!/bin/bash
# FTP Upload script for hau-oie-idmo merge changes

REMOTE_BASE="domains/hau-oie-idmo.com"
FTP_HOST="153.92.10.195"
FTP_USER="u120048630"
FTP_PASS="oieHAU@1205"
LOCAL_BASE="/Users/katd/Herd/hau-oie-idmo"

lftp -u "$FTP_USER","$FTP_PASS" ftp://$FTP_HOST <<EOF
set ssl:verify-certificate no
set ftp:ssl-allow yes
set net:timeout 30
set net:max-retries 3

# ── Controllers ──────────────────────────────────────────────────────────────
put $LOCAL_BASE/app/Http/Controllers/DeptController.php -o $REMOTE_BASE/app/Http/Controllers/DeptController.php
put $LOCAL_BASE/app/Http/Controllers/IsoManagementController.php -o $REMOTE_BASE/app/Http/Controllers/IsoManagementController.php
put $LOCAL_BASE/app/Http/Controllers/IsoDocumentController.php -o $REMOTE_BASE/app/Http/Controllers/IsoDocumentController.php

# ── Routes ───────────────────────────────────────────────────────────────────
put $LOCAL_BASE/routes/admin.php -o $REMOTE_BASE/routes/admin.php

# ── Views - Departments (admin) ───────────────────────────────────────────────
put $LOCAL_BASE/resources/views/admin/config/dept/departments.blade.php -o $REMOTE_BASE/resources/views/admin/config/dept/departments.blade.php
put $LOCAL_BASE/resources/views/admin/config/dept/create.blade.php -o $REMOTE_BASE/resources/views/admin/config/dept/create.blade.php

# ── Views - ISO IDC Dashboard ─────────────────────────────────────────────────
put $LOCAL_BASE/resources/views/iso/idc-dashboard.blade.php -o $REMOTE_BASE/resources/views/iso/idc-dashboard.blade.php

quit
EOF

echo "Upload complete!"
