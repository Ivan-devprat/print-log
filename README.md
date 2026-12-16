![Packagist Dependency Version](https://img.shields.io/packagist/dependency-v/ivan-devprat/print_log/php)
![Packagist Version](https://img.shields.io/packagist/v/ivan-devprat/print_log)
![Packagist Downloads](https://img.shields.io/packagist/dt/ivan-devprat/print_log)

# print_log()
A simple helper function for debugging PHP projects, if, like me, you prefer to use the debug.log to help you with the testing and debugging.

Easily logs any variable as readable dump to the PHP error log for debugging.

## Usage
- You may use `PrintLog::log()`.
- You'd probably be better off using the global function `print_log($var, $use_type)` because simplicity is the whole point of this package.

## Arguments
- **`$var`** is the variable you want to diplay in the log. Uses `print_r()`
- (Optional) **`$use_type`** Set to true if you want the type and length of the variable. Uses `var_dump()`