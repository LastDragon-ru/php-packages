<!-- Generated automatically. Do not edit. -->

# `lara-asp-documentator:commands`

Saves help for each command in the `namespace` into a separate file in the `target` directory.

## Usages

* `artisan lara-asp-documentator:commands [--defaults] [--] <namespace> <target>`

## Arguments

### `namespace`

The namespace of the commands.

### `target`

Directory to save generated files. It will be created if it does not exist; otherwise, all files/directories inside it will be removed.

## Options

### `--defaults`

Include application default arguments/options like `--help`, etc.
