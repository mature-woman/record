<?php

declare(strict_types=1);

namespace mirzaev\record\traits;

// Svoboda time
use svoboda\time\statement as svoboda;

// Baza database
use mirzaev\baza\database,
	mirzaev\baza\column,
	mirzaev\baza\record as baza_record,
	mirzaev\baza\enumerations\encoding,
	mirzaev\baza\enumerations\type;

// Built-in libraries
use Exception as exception,
	RuntimeException as exception_runtime,
	LogicException as exception_logic,
	InvalidArgumentException as exception_invalid_argument;

/**
 * Active Record
 *
 * The "Active Record" architectural pattern
 *
 * @see https://en.wikipedia.org/wiki/Active_record_pattern Active Record
 *
 * @package mirzaev\record\traits
 *
 * @method self __construct(?record $record) Constructor
 * @method static|false read(callable $filter) Read from the database
 * @method static|false update() Update the record in the database
 * @method void __set(string $name, mixed $value = null) Write into the database record property
 * @method mixed __get(string $name) Read from the database record property
 * @method bool __isset(string $name) Check that the database record property is initialized
 *
 * @license http://www.wtfpl.net/ Do What The Fuck You Want To Public License
 * @author Arsen Mirzaev Tatyano-Muradovich <arsen@mirzaev.sexy>
 */
trait record
{
	/**
	 * Record
	 *
	 * @var baza_record $record The record instance
	 */
	protected baza_record $record;

	/**
	 * Constructor
	 *
	 * @method baza_record|null $record The record
	 *
	 * @return void
	 */
	public function __construct(?baza_record $record = null)
	{
		// Initializing the database
		/* $this->database = new database()
			->encoding(encoding::utf8)
			->columns(
				new column('identifier', type::long_long_unsigned),
				new column('updated', type::integer_unsigned),
				new column('created', type::integer_unsigned)
			)
			->connect($this->file); */

		// Initializing the record
		$record instanceof baza_record and $this->record = $record;
	}

	/**
	 * Read
	 *
	 * Search for the record in the database
	 *
	 * @return static|false The record impementator object, if found
	 */
	public function read(callable $filter): static|false
	{
		// Reading from the database
		$record = $this->database->read(
			filter: $filter,
			amount: 1,
			offset: 0
		)[0] ?? false;

		if ($record instanceof baza_record) {
			// Initialized the record

			// Exit (success)
			return new static($record);
		}

		// Exit (fail)
		return false;
	}

	/**
	 * Update
	 *
	 * Write the record new values into the database
	 *
	 * @return static|false The updated record, if updated (new instance)
	 */
	public function update(): static|false
	{
		// Writing into the database
		$record = $this->database->read(
			filter: fn(baza_record $record) => $record->identifier === $this->record->identifier,
			update: function (baza_record &$record) {
				$this->record->updated = svoboda::timestamp();
				$record = $this->record;
			},
			amount: 1,
			offset: 0
		)[0] ?? false;

		if ($record instanceof baza_record) {
			// Initialized the record

			// Exit (success)
			return new static($record);
		}

		// Exit (fail)
		return false;
	}

	/**
	 * Write
	 *
	 * Write into the database record property
	 *
	 * @param string $name Name of the property
	 * @param mixed $value Value of the property
	 *
	 * @return void
	 */
	public function __set(string $name, mixed $value = null): void
	{
		match ($name) {
			'record' => $this->record = $value,
			default => $this->record->{$name} = $value
		};
	}

	/**
	 * Read
	 *
	 * Read from the database record property
	 *
	 * @param string $name Name of the property
	 *
	 * @return mixed Content of the property, if they are found
	 */
	public function __get(string $name): mixed
	{
		return match ($name) {
			'record' => $this->record,
			default => $this->record->{$name}
		};
	}

	/**
	 * Check for initialization
	 *
	 * Check that the database record property is initialized
	 *
	 * @param string $name Name of the property
	 *
	 * @return bool The property is initialized?
	 */
	public function __isset(string $name): bool
	{
		// Check of initialization of the property and exit (success)
		return match ($name) {
			'record' => isset($this->record),
			default => isset($this->record->{$name})
		};
	}
}
