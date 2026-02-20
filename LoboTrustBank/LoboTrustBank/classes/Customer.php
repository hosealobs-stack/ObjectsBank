<?php
class Customer {
    public $name;
    public $accounts = [];

    public function __construct($name, $accounts) {
        $this->name = $name;
        $this->accounts = $accounts;
    }
}
?>