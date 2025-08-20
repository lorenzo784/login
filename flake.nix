{
  description = "A very basic flake";

  inputs = {
    nixpkgs.url = "github:nixos/nixpkgs?ref=nixos-unstable";
    flake-utils.url = "github:numtide/flake-utils";
  };

  outputs = { self, nixpkgs, flake-utils }:
    flake-utils.lib.eachSystem [ "x86_64-linux" ] (system: let
      pkgs = import nixpkgs {
        inherit system;
        config.allowUnfree = true;
      };

      mkScript = name: text: let
        script = pkgs.writeShellScriptBin name text;
      in
      script;
      scripts = [

        (mkScript "all-format" ''
          #!/bin/bash
          prettier . --check --write && blade-formatter --write "resources/**/*.blade.php" && php-cs-fixer fix --show-progress=dots
        '')

        (mkScript "server" ''
          #!/bin/bash
          trap "echo 'killing php service...'; kill 0" SIGINT
          php artisan serve --no-reload --host=0.0.0.0  &
          php artisan queue:listen --verbose &
          pnpm run dev &
          wait
        '')
      ];

      devPackages = with nixpkgs; [
         # base stuff
        pkgs.nodejs_22
        pkgs.pnpm
        pkgs.curl
        pkgs.zip
        pkgs.unzip
        # php packages
        pkgs.php84Packages.composer
        pkgs.php84Packages.php-cs-fixer
        # extensions
        pkgs.php84Extensions.intl
        pkgs.php84Extensions.bcmath
        pkgs.php84Extensions.curl
        pkgs.php84Extensions.mysqli
        pkgs.php84Extensions.xml
        pkgs.php84Extensions.zip
        pkgs.php84Extensions.soap
        pkgs.php84Extensions.mbstring
        pkgs.php84Extensions.gd
        pkgs.php84Extensions.ftp
        pkgs.php84Extensions.xdebug
          # development
        pkgs.intelephense
        pkgs.typescript-language-server
        pkgs.blade-formatter
        pkgs.nodePackages.prettier
        pkgs.vscode-extensions.xdebug.php-debug
      ];

      postShellHook = '''';

    in
    {
      devShells.default = pkgs.mkShell {
        name = "my-dev-environment";
        nativeBuildInputs = scripts;
        packages = devPackages ++ [ pkgs.php ];
        postShellHook = postShellHook;
      };
    });
}
