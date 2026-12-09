<?php
/**
 * Minimal Easy Digital Downloads declarations for PHPStan: only the parents
 * this repo extends. No maintained EDD stub package exists; extend this file
 * when another EDD class is subclassed. Never loaded at runtime.
 */

namespace EDD\Admin\Downloads\Editor {
	abstract class Section {
		/** @var string */
		protected $id = '';
		/** @var int */
		protected $priority = 10;
		/** @var string */
		protected $icon = '';
		/** @var bool */
		protected $supports_variable_pricing = false;
		/** @var string */
		protected $requires = '';
		/** @var object|null */
		protected $item;
		public function set_item( $item ) {}
		abstract public function get_label();
		abstract public function render();
	}
}

namespace {
	class EDD_Batch_Export {
		/** @var string */
		public $export_type = '';
		/** @var int */
		public $step = 1;
		/** @var bool */
		public $is_void = false;
		/** @var bool */
		public $is_writable = true;
		/** @var bool */
		public $empty = false;
		public function __construct( $_step = 1 ) {}
		public function csv_cols() { return array(); }
		public function get_data() { return array(); }
		public function get_percentage_complete() { return 0; }
	}
}
