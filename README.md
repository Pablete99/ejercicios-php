# 🐘 PHP Fundamentals, Forms, Bootstrap 5 & Functions - DAW (Server-Side Web Development)

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![JavaScript](https://img.shields.io/badge/Vanilla_JS-ES6+-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![DAW](https://img.shields.io/badge/DAW-2nd_Year-0078D4?style=for-the-badge)
![IES Playamar](https://img.shields.io/badge/IES_Playamar-DWES-FF6B00?style=for-the-badge)

Welcome to my repository for **Server-Side Web Development** (*Desarrollo Web en Entorno Servidor - DWES*). This project compiles the complete resolution of **Worksheet I (Relación 1)**, **Worksheet II (Relación 2)**, and **Worksheet III (Relación 3)**, progressing from core PHP syntax, mathematical algorithms, and basic OOP to full-stack form handling, client/server validation, modular function libraries (`include` / `require`), recursion, regular expressions, and data sanitization with `filter_var`.

---

## 👨‍💻 Developer Profile

**Pablo González González**  
*Higher Vocational Training Student in Web Application Development (2nd Year DAW)*  
📍 IES Playamar (Torremolinos, Spain)

- 🛠️ **Technical Stack:** PHP 8, Bootstrap 5, Vanilla JavaScript, HTML5/CSS3, SQL, Git & GitHub.
- 🚀 **Focus:** Clean code architecture, Separation of Concerns (SoC), input sanitization/validation, and modular backend logic.

---

## 📂 Repository Structure

```text
ejercicios-php/
├── index.html          # Global Super-Index Dashboard (Bootstrap 5 Navbar, Cards & Footer)
├── relacion_1/         # Worksheet I: PHP Fundamentals, Arrays, Loops & Algorithms (20 exercises)
├── relacion_2/         # Worksheet II: Forms, GET/POST, Bootstrap 5, JS & PHP Validation (20 exercises)
└── relacion_3/         # Worksheet III: Modular Functions, Libraries, Regex & Sanitization (20 exercises)
```

---

## 📚 Worksheet I (`relacion_1`): PHP Initial Exercises & Algorithms

Covers foundational PHP programming, scalar data types, superglobals, array structures, control flow, mathematical algorithms, and introductory Object-Oriented Programming.

| # | Exercise | Core Concepts & Key Topics |
| :---: | :--- | :--- |
| **01** | **Hello World & Server Info** | PHP tags inside HTML, `echo`, inline styling, `phpversion()`, `phpinfo()`, `date()`. |
| **02** | **Scalar Data Types** | `bool`, `int`, `float`, `string`, variable variables (`$$`), `var_dump()`, formatted `printf()`. |
| **03** | **Superglobals (`$_SERVER`)** | Associative superglobal arrays, server metadata inspection, `var_dump()` vs `print_r()`. |
| **04** | **Constant Indexed Array** | Days of the week array, `count()`, sequential `for` loops, dynamic HTML ordered lists (`<ol>`). |
| **05** | **Constant Associative Array** | Weekly max temperatures, `foreach` traversal, `+=` accumulator, HTML tables (`<table>`). |
| **06** | **Basic OOP (`Fruta` Class)** | Class declaration, properties, visibility, getters & setters (`set_name()`, `get_name()`), instances. |
| **07** | **Final Grade Calculator** | Arithmetic mean, unjustified absence penalties (`-0.25`), conditional `if/else` branching. |
| **08** | **Parallel Associative Arrays** | Weighted grading rubric vs student grades, key-based array lookup, `foreach` computation. |
| **09** | **Triangle Classifier** | Nested `if` statements, boolean operators (`&&`, `||`, `!`) for equilateral, isosceles, and scalene. |
| **10** | **Quadratic Equation Solver** | Discriminant calculation ($b^2 - 4ac$), `pow()`, `sqrt()`, handling real roots. |
| **11** | **Quadratic Equation (Refactored)** | Edge-case handling ($a=0$, $b=0$, $c=0$), zero-division prevention, clean refactoring. |
| **12** | **Qualitative Grade Evaluator** | `switch` multiple branching, strict range validation (`1–10` integer check). |
| **13** | **Factorial Calculator** | Decremental `for` loop, product accumulator, step-by-step trace, overflow awareness. |
| **14** | **Sum of First $N$ Naturals** | Incremental `for` loop, sum accumulator, positive integer input validation. |
| **15** | **Prime Number Checker** | `for` vs `while` loops, divisor counter, early loop termination with `break`. |
| **16** | **Divisors Visualizer** | `while` loop iteration, conditional CSS highlighting for exact divisors. |
| **17** | **Euclidean Division** | Integer quotient and remainder computation via successive subtraction (`while`). |
| **18** | **Greatest Common Divisor (GCD)** | Euclid's algorithm implementation using iterative subtraction and remainder reduction. |
| **19** | **Decimal to Binary Converter** | Base-2 conversion via successive divisions, `array_push()`, string/array reversal. |
| **20** | **Multi-Base Converter (2, 8, 16)** | Binary, Octal, and Hexadecimal conversion using `do-while`, `switch`, and validation. |

---

## 🎨 Worksheet II (`relacion_2`): Forms, Bootstrap 5 & Validation

Focuses on connecting HTML5/Bootstrap 5 frontends with PHP 8 backends, applying Separation of Concerns (SoC), and implementing multi-layer validation (HTML5 attributes, Vanilla JS, and server-side PHP).

| # | Exercise | Core Concepts & Key Topics |
| :---: | :--- | :--- |
| **01** | **Basic PHP Calculator** | HTML `<form>`, `<input>`, `<select>` (`+`, `-`, `*`, `/`, `%`), `GET` vs `POST` comparison. |
| **02** | **Bootstrap 5 Styling (Relación 1)** | Integrating Bootstrap 5 CDN to modernize the `index.html` of Worksheet I. |
| **03** | **Global Super-Index Portal** | Responsive navigation bar, Bootstrap `card` grid per worksheet, and custom `footer`. |
| **04** | **Styled Ordered Lists** | Refactoring Exercise 1.4 using Bootstrap 5 list group classes (`list-group-numbered`). |
| **05** | **Styled Tables & UI Components** | Refactoring Exercise 1.5 with Bootstrap `table` classes, buttons, spinners, and badges. |
| **06** | **Mockaroo Directory Table** | Rendering realistic user datasets (name, surname, email, phone) in PHP + Bootstrap 5 tables. |
| **07** | **Two-Number Input Template** | Reusable Bootstrap 5 form template for numeric data capture. |
| **08** | **Bootstrap Calculator + HTML5 Validation** | Aesthetic form redesign + native HTML5 validation (`required`, `type="number"`, `step`). |
| **09** | **Self-Processing Calculator (`match`)** | Single-file form + logic using `$_SERVER['REQUEST_METHOD']` and PHP 8 `match` expression. |
| **10** | **Decoupled Calculator (SoC)** | Separating HTML input capture from PHP processing script via `$_GET` / `$_POST`. |
| **11** | **Decoupled Grade Calculator** | Refactoring Exercise 1.7 with Bootstrap 5, HTML5 validation, and separated backend logic. |
| **12** | **Student Rubric Form (HTML5 Validation)** | Refactoring Exercise 1.8 with name/email fields, 4 grade inputs, and boundary testing. |
| **13** | **Vanilla JS Validation (Rubric)** | Client-side validation with `addEventListener`, `onsubmit`, `trim()`, type checks, and DOM styling. |
| **14** | **Grade Evaluator + Progress Bar** | Refactoring Exercise 1.12 with Bootstrap 5 form, JS validation, and dynamic `progress-bar` output. |
| **15** | **All-in-One Grade Evaluator** | Combining Bootstrap UI, JS validation, and PHP processing in one file (analyzing SoC trade-offs). |
| **16** | **Prime or Divisors (Radio Buttons)** | Unified Exercises 1.15 & 1.16 with mutually exclusive `radio` inputs and positive integer validation. |
| **17** | **Euclid Division & GCD (Checkboxes)** | Refactoring Exercise 1.17 with `checkbox` options (quotient, remainder, or both) + validation. |
| **18** | **Bootstrap Binary Converter** | Refactoring Exercise 1.19 with responsive Bootstrap 5 input and formatted binary output. |
| **19** | **Base Converter with `match`** | Refactoring Exercise 1.20 using `<select>` (default binary) and PHP 8 `match` vs `switch`. |
| **20** | **Strict Select Validation (`value="0"`)** | Adding `"Select an option"` placeholder (`value="0"`) to enforce conscious user selection in forms. |

---

## 🧩 Worksheet III (`relacion_3`): Modular Functions, Libraries, Regex & Sanitization

Focuses on code reusability via custom user-defined functions, shared PHP libraries (`functionsRel3.php`), pass-by-value vs pass-by-reference, recursion, string manipulation, regular expressions (`preg_match`), and server-side sanitization/validation (`filter_var`, `htmlspecialchars`).

| # | Exercise | Core Concepts & Key Topics |
| :---: | :--- | :--- |
| **01** | **Prime Numbers Function (`esPrimo`)** | User-defined boolean function `esPrimo($num)` to list primes up to a user-submitted limit. |
| **02** | **Factorial (Iterative & Recursive)** | Modularizing factorial calculation comparing iterative loops vs recursive function calls. |
| **03** | **GCD Function (Iterative & Recursive)** | Euclidean algorithm encapsulated in reusable iterative and recursive PHP functions. |
| **04** | **Custom Library (`functionsRel3.php`)** | Extracting math/utility functions into an external library loaded via `include` / `require_once`. |
| **05** | **Decoupled Form + Library Integration** | Separating HTML view (`ejercicio5a.html`) and PHP processing (`ejercicio5b.php`) using custom functions. |
| **06** | **Dice Roll Simulation (Fair vs Loaded)** | Simulating 6-sided fair and biased dice throws (`rand()` / `mt_rand()`) and frequency distribution. |
| **07** | **Date & Time Utilities in Spanish** | Functions returning current day of the week and month name localized in Spanish. |
| **08** | **String Case Converters (`8a` & `8b`)** | Functions transforming text into uppercase, lowercase, or both simultaneously via checkboxes/radios. |
| **09** | **Longest Word Finder** | String tokenization (`explode()`) and length comparison (`mb_strlen()`) to extract the longest word. |
| **10** | **Reverse Words in String** | Splitting sentences into words and reconstructing them in reverse order (`array_reverse()`, `implode()`). |
| **11** | **Pass-by-Reference & `swap()` Library** | Variable swapping (`swap(&$n1, &$n2)`) and in-place array reversal (`invierteArray(&$arr)`) in `functionsRel3.php`. |
| **12** | **Bubble Sort by Reference** | Sorting string/numeric arrays in ascending order using pass-by-reference (`&$array`) and `swap()`. |
| **13** | **String Analytics & Palindrome Check** | Reversing strings, word counting, and palindrome verification (`strrev()`, `mb_strtolower()`). |
| **14** | **Circle, Circumference & Sphere Closures** | Anonymous functions (`Closure`) computing $2\pi r$, $\pi r^2$, and $\frac{4}{3}\pi r^3$ formatted with `round()`. |
| **15** | **Arrow Functions (`fn`) Geometry** | Refactoring Exercise 14 using PHP 7.4+ concise arrow function syntax (`fn($r) => ...`). |
| **16** | **Array Callbacks (`array_map`, `array_filter`)** | Functional array processing: checking positives, multiples of 5, prime filtering, squaring, and doubling. |
| **17** | **Advanced Array Functions (`array_walk`)** | Checking odd values, multiples of 3, `array_intersect()`, `array_filter()` primes, and `array_walk()` cubes. |
| **18** | **Random Menu Generator** | Dynamic meal generator combining associative arrays of courses with Bootstrap 5 card presentation. |
| **19** | **Weighted Menu + Dish Imagery** | Probability-weighted dish selection (`img/` assets) displaying generated menus with visual cards. |
| **20** | **Input Sanitization & Validation (`filter_var`)** | Hardening forms with `trim()`, `htmlspecialchars()`, `FILTER_SANITIZE_*`, `FILTER_VALIDATE_EMAIL/INT/URL`, and regex. |

---

## ⚙️ How to Run Locally (XAMPP)

1. **Clone the repository** into your local server's root directory (`htdocs`):
   ```bash
   cd C:\xampp\htdocs
   git clone [https://github.com/Pablete99/ejercicios-php.git](https://github.com/Pablete99/ejercicios-php.git)
   ```
2. **Start Apache** from the **XAMPP Control Panel**.
3. **Open your browser** and navigate to the Super-Index:
   ```text
   http://localhost/ejercicios-php/
   ```

---

## 📝 License & Academic Context

Developed for educational purposes as part of the **2nd Year DAW (Desarrollo de Aplicaciones Web)** curriculum at **IES Playamar**.
