# Releasing Hotmess Sweets Theme

Every change to the theme is published to GitHub as a release with an installable
zip asset. Follow these steps for **each** change.

## 1. Decide the version bump

Versioning follows strict semantic versioning — bump exactly one segment:

| Change type | Bump | Example |
|---|---|---|
| Bug fix / minor tweak | patch `x.x.+1` | `1.0.0 → 1.0.1` |
| New feature | minor `x.+1.0` | `1.0.1 → 1.1.0` |
| Breaking change | major `+1.0.0` | `1.1.0 → 2.0.0` |

## 2. Update the version in the files

Both locations must be updated together:

- `hotmess-sweets/style.css` → header field `Version: x.x.x`
- `hotmess-sweets/functions.php` → `define( 'HOTMESS_SWEETS_VERSION', 'x.x.x' );`

Optionally also update the badge in `hotmess-sweets/README.md`.

## 3. Commit, tag, zip and release

```bash
cd /workspace
# after editing the version numbers:
git add -A
git commit -m "Release v1.0.1: <short description>"
git tag v1.0.1
git push origin master --tags

python3 -c "import shutil; shutil.make_archive('hotmess-sweets-1.0.1', 'zip', root_dir='.', base_dir='hotmess-sweets')"

# create the release + upload the zip via the GitHub API (see below)
```

Release creation via API (replace `1.0.1` accordingly):

```bash
curl -s -X POST -H "Authorization: Bearer $GITHUB_TOKEN" \
  https://api.github.com/repos/chrism2015a/hotmess-sweets-theme/releases \
  -d '{"tag_name":"v1.0.1","name":"Hotmess Sweets Theme v1.0.1","body":"<release notes>"}'

curl -s -X POST -H "Authorization: Bearer $GITHUB_TOKEN" \
  -H "Content-Type: application/zip" \
  --data-binary @hotmess-sweets-1.0.1.zip \
  "https://uploads.github.com/repos/chrism2015a/hotmess-sweets-theme/releases/<RELEASE_ID>/assets?name=hotmess-sweets-1.0.1.zip"
```

## Conventions

- Repo: `chrism2015a/hotmess-sweets-theme` (default branch `master`)
- Tags/releases use a `v` prefix: `v1.0.0`
- Zip asset name: `hotmess-sweets-<version>.zip`, built from the `hotmess-sweets/` folder
- Release body should list what changed and, for the first release, install instructions