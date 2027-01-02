<?php namespace Tamtamchik\NameCase\Test;

use DateTime;
use PHPUnit\Framework\TestCase;
use Tamtamchik\NameCase\Formatter;

final class NameCaseTest extends TestCase
{
    private $names = [
        // General
        "Keith", "Yuri's", "Leigh-Williams", "McCarthy",
        "O'Callaghan", "St. John", "von Streit",
        "van Dyke", "Van", "ap Llwyd Dafydd",
        "al Fahd", "Al",
        "el Grecco",
        "Ben Gurion", "Ben",
        "Bat Sheva", "Bat",
        "da Vinci",
        "di Caprio", "du Pont", "de Legate",
        "del Crond", "der Sind", "van der Post", "van den Thillart",
        "ter Zanden", "ten Brink",
        "von Trapp", "la Poisson", "le Figaro",
        "Mack Knife", "Dougal MacDonald",
        "Aharon ben Amram Ha-Kohein",
        "Yusof bin Ishak", "Fatimah binti Ali", "Aminah binte Musa",
    ];

    private $macNames = [
        // Mac exceptions
        "Machin", "Machlin", "Machar",
        "Mackle", "Macklin", "Mackie",
        "Macquarie", "Machado", "Macevicius",
        "Maciulis", "Macias", "MacMurdo",
    ];

    private $romanNames = [
        // Roman numerals
        "Henry VIII", "Louis III", "Louis XIV",
        "Charles II", "Fred XLIX",
    ];

    private $initialNames = [
        // Two letter initials names should remain capital with and without periods
        "JJ Abrams", "JD Salinger", "AJ Michalka",
        "J. F. Kennedy", "J.F. Kennedy",
        // Except for some specifics
        "Mr Smith",
        "Ms Smith",
        "Dr Martin Luther King Jr",
        "St Patrick",
        "Martin Luther King Sr",
        "Lt Worf",
    ];

    /** Test numbers. */
    public function testNumbersAreUnaffected(): void
    {
        $properCased = '42';
        $this->assertEquals($properCased, Formatter::nameCase(mb_strtolower($properCased)));
    }

    /** Test dates. */
    public function testDatesAreUnaffected(): void
    {
        $properCased = (new DateTime('now'))->format('Y-m-d H:i:s');
        $this->assertEquals($properCased, Formatter::nameCase(mb_strtolower($properCased)));
    }

    /** Test nulls. */
    public function testNullsAreUnaffected(): void
    {
        $properCased = null;
        $this->assertEquals($properCased, Formatter::nameCase($properCased));
    }

    /** Test base UTF-8 support. */
    public function testInternationalization(): void
    {
        $properCased = 'Iñtërnâtiônàlizætiøn';
        $this->assertEquals($properCased, Formatter::nameCase(mb_strtolower($properCased)));
    }

    /** Test static call. */
    public function testStatic(): void
    {
        foreach ($this->names as $name) {
            $this->assertEquals($name, Formatter::nameCase(mb_strtolower($name)));
        }
    }

    /** Test instantiation. */
    public function testInstantiation(): void
    {
        $formatter = new Formatter();

        foreach ($this->names as $name) {
            $this->assertEquals($name, $formatter->nameCase(mb_strtolower($name)));
        }
    }

    /** Test empty string. */
    public function testEmptyString(): void
    {
        $this->assertEquals("", Formatter::nameCase());
    }

    /** Test irish exceptions. */
    public function testIrishExceptions(): void
    {
        foreach ($this->macNames as $name) {
            $this->assertEquals($name, Formatter::nameCase(mb_strtolower($name)));
        }
    }

    /** Test roman numerals. */
    public function testRomanNumerals(): void
    {
        foreach ($this->romanNames as $name) {
            $this->assertEquals($name, Formatter::nameCase(mb_strtolower($name)));
        }
    }

    /** Test initials */
    public function testInitials(): void
    {
        foreach ($this->initialNames as $name) {
            $this->assertEquals($name, Formatter::nameCase(mb_strtolower($name)));
        }
    }

    private $programmers = [
        "Michael Abrash", "Scott Adams", "Leonard Adleman", "Alfred Aho", "J.J. Allaire",
        "Andrei Alexandrescu", "Paul Allen", "Eric Allman", "Marc Andreessen",
        "Bill Atkinson", "John Backus", "Richard Bartle", "Brian Behlendorf",
        "Kent Beck", "Donald Becker", "Doug Bell", "Fabrice Bellard",
        "Tim Berners-Lee", "Daniel J. Bernstein", "Sabeer Bhatia", "Eric Bina",
        "Marc Blank", "Joshua Bloch", "Grady Booch", "Bert Bos",
        "Stephen Richard Bourne", "David Bradley", "Andrew Braybrook", "Lawrence M. Breed",
        "Jack E. Bresenham", "Dan Bricklin", "Walter Bright", "Richard Brodie",
        "Andries Brouwer", "Danielle Bunten Berry", "Dries Buytaert", "Steve Capps",
        "John D. Carmack", "Vinton Cerf", "Ward Christensen", "Edgar F. Codd",
        "Bram Cohen", "Alain Colmerauer", "Alan Cooper", "Alan Cox",
        "Brad Cox", "Mike Cowlishaw", "Mark Crispin", "Ward Cunningham",
        "William Crowther", "Dave Cutler", "Ole-Johan Dahl", "James Duncan Davidson",
        "L. Peter Deutsch", "Edsger Dijkstra", "Matt Dillon", "Jack Dorsey",
        "Martin Dougiamas", "Adam Dunkels", "Les Earnest", "Brendan Eich",
        "Larry Ellison", "Marc Ewing", "Dan Farmer", "Stuart Feldman",
        "David Filo", "Brad Fitzpatrick", "Andrew Fluegelman", "Brian Fox",
        "Martin Fowler", "Jim Fruchterman", "Elon Gasper", "Bill Gates",
        "Steve Gibson", "John Gilmore", "Adele Goldberg", "Ryan C. Gordon",
        "James Gosling", "Bill Gosper", "Andrew Gower", "Paul Gower",
        "Paul Graham", "John Graham-Cumming", "Ralph Griswold", "Richard Greenblatt",
        "Scott Guthrie", "Andi Gutmans", "Jim Hall", "David Heinemeier Hansson",
        "David Albert Huffman", "Rebecca Heineman", "Anders Hejlsberg", "Ted Henter",
        "Andy Hertzfeld", "Rich Hickey", "D. Richard Hipp", "C. A. R. Hoare",
        "James Holmes", "Grace Hopper", "Dave Hyatt", "Miguel de Icaza",
        "Roberto Ierusalimschy", "Dan Ingalls", "Geir Ivarsøy",
        "Kenneth E. Iverson", "Toru Iwatani", "Bo Jangeborg", "Paul Jardetzky",
        "Lynne Jolitz", "William Jolitz", "Stephen C. Johnson", "Bill Joy",
        "Robert K. Jung", "Poul-Henning Kamp", "Mitch Kapor", "Phil Katz",
        "Alan Kay", "Mel Kaye", "John George Kemeny", "Stan Kelly-Bootle",
        "Brian Kernighan", "Gary Kildall", "Tom Knight", "Jim Knopf",
        "Donald E. Knuth", "Andrew Koenig",
        /* "Andre LaMothe", Combined La names are an issue */
        "Tom Lane", "Leslie Lamport", "Butler Lampson", "Sam Lantinga",
        "Richard H. Lathwell", "Chris Lattner", "Samuel J Leffler", "Rasmus Lerdorf",
        "Michael Lesk", "Gordon Letwin", "Rockford Lhotka", "Håkon Wium Lie", "Robert Love", "Ada Lovelace",
        /* "Al Lowe", Al is an issue */
        "Raphael Manfredi", "Khaled Mardam-Bey", "Yukihiro Matsumoto", "John McCarthy", "Craig McClanahan",
        "Daniel D. McCracken", "Douglas McIlroy", "Shawn McKenzie", "Marshall Kirk McKusick",
        "Bertrand Meyer", "Scott Meyers", "Bob Miner", "Jeff Minter",
        "Lou Montulli", "Bram Moolenaar", "David Moon", "Charles H. Moore",
        "Roger Moore", "Mike Muuss", "Patrick Naughton", "Peter Naur",
        "Fredrik Neij", "Graham Nelson", "Peter Norton", "Kristen Nygaard",
        "Ed Oates",
        "Martin Odersky", "Jarkko Oikarinen", "Oliver Twins",
        "John Ousterhout", "Onel de Guzman", "Larry Page", "Alexey Pajitnov",
        "Seymour Papert", "Tim Paterson", "Markus Persson", "Jeffrey Peterson",
        "Charles Petzold", "Rob Pike", "Kent Pitman", "Theo de Raadt",
        "Jef Raskin", "Eric S. Raymond", "Hans Reiser", "John Resig",
        "Craig Reynolds", "Dennis Ritchie", "Ron Rivest", "John Romero",
        "Blake Ross", "Guido van Rossum", "Jeff Rulifson", "Rusty Russell",
        "Steve Russell", "Mark Russinovich", "Bob Sabiston", "Muni Sakya",
        "Carl Sassenrath", "Chris Sawyer", "Bill Schelter", "Randal L. Schwartz",
        "Adi Shamir", "Mike Shaver", "Cliff Shaw", "Zed Shaw",
        "Emily Short", "Jacek Sieka", "Ken Silverman", "Charles Simonyi",
        "Colin Simpson", "Rich Skrenta", "Matthew Smith", "Henry Spencer",
        "Joel Spolsky", "Quentin Stafford-Fraser", "Richard Stallman", "Guy Steele",
        "Alexander Stepanov", "Ludvig Strigeus", "Bjarne Stroustrup", "Zeev Suraski",
        "Gerald Jay Sussman", "Herb Sutter", "Gottfrid Svartholm", "Tim Sweeney",
        "Andrew S. Tanenbaum", "Audrey Tang", "Simon Tatham", "Larry Tesler",
        "Jon Stephenson von Tetzchner", "Avie Tevanian", "Ken Thompson",
        "Michael Tiemann", "Linus Torvalds", "Andrew Tridgell", "Roy Trubshaw",
        "Bob Truel", "Wietse Venema", "Pat Villani", "Paul Vixie",
        "Patrick Volkerding", "Larry Wall", "Bob Wallace", "John Walker",
        "John Warnock", "Joseph Weizenbaum", "Robert Watson", "Pei-Yuan Wei",
        "Peter J. Weinberger", "Andrew Welch", "David Wheeler", "Arthur Whitney",
        "Bruce Wilcox", "Evan Williams", "Roberta Williams", "Sophie Wilson",
        "Dave Winer", "Niklaus Wirth", "Stephen Wolfram", "Don Woods",
        "Steve Wozniak", "Will Wright", "Jerry Yang", "Victor Yngve",
        "Jamie Zawinski", "Philip Zimmermann", "Mark Zuckerberg"
    ];

    /** Test http://en.wikipedia.org/wiki/List_of_programmers . */
    public function testListOfProgrammers(): void
    {
        foreach ($this->programmers as $name) {
            $this->assertEquals($name, Formatter::nameCase(mb_strtolower($name)));
        }
    }

    /** Combining marks are part of the word they are in. */
    public function testDecomposedCharacters(): void
    {
        $this->assertEquals("Zoe\u{308}lle Nu\u{303}ez", Formatter::nameCase("zoe\u{308}lle nu\u{303}ez"));
        $this->assertEquals("Rene\u{301} O'Brien", Formatter::nameCase("RENE\u{301} O'BRIEN"));
    }

    /** Short post-nominals are only recognised at the end of the name, not at the end of each line. */
    public function testMultipleLines(): void
    {
        $this->assertEquals("Yo-Yo Ma\nJane Smith", Formatter::nameCase("yo-yo ma\njane smith"));
        $this->assertEquals("Jane Smith MA\n", Formatter::nameCase("jane smith ma\n"));
    }

    public function testInvalidUtf8(): void
    {
        $this->assertSame('', Formatter::nameCase("john\xff"));
    }

    public function testNoDeprecations(): void
    {
        $deprecations = [];
        set_error_handler(function ($level, $message) use (&$deprecations) {
            $deprecations[] = $message;
            return true;
        }, E_DEPRECATED);

        try {
            Formatter::nameCase('ANGUS MACDONALD III &AMP; JJ VAN DER BERG PHD', ['spanish' => true]);
        } finally {
            restore_error_handler();
            Formatter::setOptions(['spanish' => false]);
        }

        $this->assertSame([], $deprecations);
    }

    public function testLowerCaseWords(): void
    {
        $properCased = "Prince Philip, Duke of Edinburgh";
        $this->assertEquals($properCased, Formatter::nameCase(mb_strtolower($properCased)));
    }
}
