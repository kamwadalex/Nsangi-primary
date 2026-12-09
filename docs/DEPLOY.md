# Production deployment

Site: https://nsangiparentsprimaryschool.com

`.github/workflows/deploy.yml` builds the Laravel app and deploys it over SSH after every push to `main`. You can also start it manually from the repository's **Actions** tab.

## GitHub Actions secret

In the repository, open **Settings → Secrets and variables → Actions** and add this repository secret:

| Secret | Value |
|---|---|
| `SSH_PRIVATE_KEY` | Contents of the private key whose public key is authorized for this SSH account |

Do not add the private key or database password to the repository. The workflow preserves the server's `.env`, `storage/`, and `public/storage/` when uploading files.

No host-key secret is needed: the workflow pins the server's observed ED25519 host key and requires an exact match. Its fingerprint is `SHA256:leU0ZK/uAvvS4xD0BwVkeOeep3FzA3oBBL5KvUPhM9M`. If the hosting provider rotates the server key, verify the replacement fingerprint with the provider before updating the pin.

## Server setup

1. Use the authorized deployment key's **private** key contents for `SSH_PRIVATE_KEY`. The corresponding public key must be authorized for `wjsdxueorw` on port `21098`. If the `nsangi` key created on your workstation is the authorized one, use `C:\Users\FRED\.ssh\nsangi` as the source; never share or commit that file.
2. `SSH_PATH` is set to `/home/wjsdxueorw/nsangiparentsprimaryschool.com`, which exists and is writable over SSH. Configure the domain's document root as `/home/wjsdxueorw/nsangiparentsprimaryschool.com/public`, not the Laravel project root. If cPanel does not allow that document root, use a separate application directory outside the document root and update `SSH_PATH`.
3. Create the MySQL database and user in cPanel. Set the server-side `.env` to use database `wjsdxueorw_nsangidb`, user `wjsdxueorw_nsangi_user`, and the database password configured in cPanel. Keep `APP_DEBUG=false`, set the production `APP_URL`, and configure a valid `APP_KEY`. The workflow never overwrites `.env`.
4. Ensure the SSH account can run PHP 8.2+ and has `rsync`, `bash`, and the PHP extensions required by Laravel available.
5. Add the secrets, then push to `main` or run **Deploy production** from the **Actions** tab. Confirm the deployment job succeeds and check the production site.

The workflow builds frontend assets and installs production Composer dependencies in GitHub Actions, uploads the built application, then runs the post-deploy script to link storage, run migrations, and cache Laravel configuration, routes, and views.

On a new deployment, import the bundled default site images once from the application directory with `php artisan db:seed --class=Database\Seeders\SiteImageSeeder --force`. The image seeder fills missing defaults without replacing existing settings, gallery entries, or prefect photos. Do not run it again if an administrator has deleted default gallery entries.

If the database is otherwise empty after the first deployment, seed the remaining application data only after reviewing the seeder contents. Do not run `php artisan db:seed --force` blindly on production.
