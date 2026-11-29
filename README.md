This is the source for my personal site. 

You should use the `symfony` CLI command as a prefix for the majority of tasks when working with this project in development.

### Code quality control
Use the following commands to tighten up code before pushing to the remote repository:
* `symfony composer phpstan`: Runs PHPStan static analysis in order to point out any bugs or general problems with the code.
* `symfony composer pint`: Runs Laravel Pint with the `'symfony'` preset, acts as a code style fixer.
* `symfony php bin/phpunit --testdox`: Runs the full PHPUnit test suite with some nicer visuals.


