# MIGX Generator for MODX 3

[Русский](https://github.com/Arahort/migxgenerator/blob/master/README.md) · [Releases](https://github.com/Arahort/migxgenerator/releases/latest) · [MIT](https://github.com/Arahort/migxgenerator/blob/master/LICENSE)

A visual configuration builder for MIGX template variables. It adds a **MIGX Generator** button to the TV input options and helps configure fields and grid columns without writing JSON by hand. Russian and English interfaces are included.

![MIGX field generator with the TV input type selector](https://raw.githubusercontent.com/Arahort/migxgenerator/master/docs/images/migx-generator.png)

![Configured MIGX fields and generated code examples](https://raw.githubusercontent.com/Arahort/migxgenerator/master/docs/images/migx-generator-result.png)

![Form Tabs and Grid Columns JSON in the TV settings](https://raw.githubusercontent.com/Arahort/migxgenerator/master/docs/images/migx-tv-configuration.png)

**[Download the 1.0.0-pl installation package](https://github.com/Arahort/migxgenerator/releases/download/v1.0.0/migxgenerator-1.0.0-pl.transport.zip)**

Install the file ending in `.transport.zip` from [Releases](https://github.com/Arahort/migxgenerator/releases/latest). The package registers its namespace, plugin and MODX event bindings automatically.

## Requirements

- MODX Revolution 3.x.
- A working MIGX installation compatible with your MODX 3 version.
- Permission to install packages and edit template variables.

Install MIGX separately. Using the generator does not require Node.js, Nuxt or a website build.

## Installation

1. Download the [installation package](https://github.com/Arahort/migxgenerator/releases/download/v1.0.0/migxgenerator-1.0.0-pl.transport.zip). **Do not extract it.**
2. Upload it to the target MODX installation's `core/packages/` directory using your hosting file manager or IDE deployment tool.
3. Open **Extras → Installer** in the MODX manager. The section name may vary by localization.
4. Choose **Add New Package → Search Locally for Packages**, confirm the scan and install `migxgenerator`.
5. Clear the MODX cache, then reload the manager with the browser cache cleared.
6. Open a TV with input type `migx`. The **MIGX Generator** button appears in its input options.

Component paths use the current MODX settings. The domain, manager directory and installation subdirectory are not hardcoded.

## Configuration options

- Field name, caption, input type or a reference to another TV.
- Option values and a default value.
- Source and `configs` for nested MIGX inputs.
- Grid visibility, sorting and a column renderer.

The generator produces **Form Tabs** and **Grid Columns** JSON, plus chunk and `getImageList` call examples.

## Usage

1. Open the generator in the TV input options. An existing single-tab configuration is imported automatically.
2. Add or edit fields and select the columns to display.
3. Click **Generate**. The JSON is inserted into the TV options; code examples are shown separately for copying.
4. Review the result and save the TV using the standard MODX save button.

The generator does not save the TV automatically, change resource TV values or create actual chunks and snippets.

### Limitations

The generator supports **one tab** and the settings exposed in its interface. Multi-tab configurations are protected from being overwritten; edit them manually.

Additional options that are not exposed in the interface are not preserved when generating again. Keep a copy of the original Form Tabs and Grid Columns JSON before processing an advanced configuration.

## Updating and uninstalling

Reinstallation matches the `migxgenerator` namespace, `MIGX Generator` category and `MIGXGenerator` plugin by name. It updates the objects and two event bindings without creating duplicates.

If the component was installed manually, the package takes ownership of the matching objects and directories. Keep a copy before switching to package management.

Uninstalling removes its namespace, category, plugin, event bindings and directories:

```text
core/components/migxgenerator/
assets/components/migxgenerator/
```

This also applies to matching files and objects previously installed manually. Do not store custom files in the component directories. MIGX itself, TV configurations and saved resource TV values are retained.

## Source and build

```text
assets/components/migxgenerator/  Manager JavaScript and CSS
core/components/migxgenerator/    Plugin and ru/en lexicons
_build/                          CLI builder and requirements validator
docs/                            Validation notes
dist/                            Local build output, excluded from Git
```

Building requires PHP CLI with ZIP support and a complete MODX 3 core with its Composer dependencies (`core/vendor/`). Run this command from the repository root:

```sh
php _build/build.transport.php /absolute/path/to/modx/core
```

The installation archive and its `.sha256` file are written to `dist/`. The builder uses the native MODX/xPDO transport classes, does not load site configuration and blocks database connections.

Before rebuilding, move the previous archive and unpacked build directory out of `dist/`. The builder stops if output for this version already exists.

## Validation

Installation, reinstallation, uninstallation and TV preservation were checked using MODX **3.2.4-pl**, PHP **8.1.9** and MySQL **8.0.30**. The browser checks used actual ExtJS 3.4.1.1 and passed **44 checks** across ru/en.

These checks used an isolated model database and a browser fixture with test TV fields. A complete installation through another site's manager UI was not tested. See [docs/validation.md](https://github.com/Arahort/migxgenerator/blob/master/docs/validation.md) for the scope and limitations.

## License and author

[MIT](https://github.com/Arahort/migxgenerator/blob/master/LICENSE). Author: [Arahort](https://arahort.pro) — alex@arahort.pro.

[MODX documentation: installing local packages](https://docs.modx.com/current/en/building-sites/extras).
