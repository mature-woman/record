<?php

declare(strict_types=1);

namespace mirzaev\record\interfaces;

// Baza database
use mirzaev\baza\record as baza_record;

// Built-in libraries
use InvalidArgumentException as exception_invalid_argument;

/**
 * Active Record
 *
 * The "Active Record" architectural pattern
 *
 * @see https://en.wikipedia.org/wiki/Active_record_pattern Active Record
 *
 * @package mirzaev\record\interfaces
 *
 * @method void __construct(record|null $record) Constructor
 * @method static|false read(callable $filter) Read from the database
 * @method static|false update() Update the record in the database
 *
 * @license http://www.wtfpl.net/ Do What The Fuck You Want To Public License
 * @author Arsen Mirzaev Tatyano-Muradovich <arsen@mirzaev.sexy>
 */
interface record
{
	/**
	 * Constructor
	 *
	 * @throws exception_invalid_argument If not initialized the database columns parameters
	 *
	 * @param baza_record|null $record The record
	 *
	 * @return void
	 */
	public function __construct(?baza_record $record = null);

	/**
	 * Read
	 *
	 * Search for the record in the database
	 *
	 * @return static|false The record impementator object, if found
	 */
	public function read(callable $filter): static|false;

	/**
	 * Update
	 *
	 * Write the record new values into the database
	 *
	 * @return static|false The updated record, if updated (new instance)
	 */
	public function update(): static|false;
}
