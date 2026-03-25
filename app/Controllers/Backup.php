<?php

namespace App\Controllers;

use App\Models\Login_model;

class Backup extends BaseController
{
    protected $login_model;

    function __construct()
    {
        $this->login_model = new Login_model();
    }

    function export_database()
    {
        if (!$this->session->has('auth_login')) {
            redirect('login');
        }

        $db = \Config\Database::connect();
        $database_name = $db->getDatabase();
        
        $tables = $db->listTables();
        
        $sql = "-- Database Backup\n";
        $sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
        $sql .= "-- Database: " . $database_name . "\n\n";
        
        foreach ($tables as $table) {
            $sql .= $this->get_table_structure($db, $table);
            $sql .= $this->get_table_data($db, $table);
        }
        
        $filename = $database_name . '_' . date('Y-m-d_H-i-s') . '.sql';
        
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($sql));
        
        echo $sql;
        exit;
    }

    private function get_table_structure($db, $table)
    {
        $sql = "\n-- Table structure for table `" . $table . "`\n";
        $sql .= "DROP TABLE IF EXISTS `" . $table . "`;\n";
        
        $result = $db->query("SHOW CREATE TABLE `" . $table . "`")->getResult();
        
        if (!empty($result)) {
            $sql .= $result[0]->{'Create Table'} . ";\n";
        }
        
        return $sql;
    }

    private function get_table_data($db, $table)
    {
        $sql = "\n-- Dumping data for table `" . $table . "`\n";
        
        $rows = $db->table($table)->get()->getResult();
        
        if (!empty($rows)) {
            $sql .= "INSERT INTO `" . $table . "` VALUES\n";
            
            $values = array();
            foreach ($rows as $row) {
                $row_values = array();
                foreach ((array)$row as $value) {
                    if ($value === null) {
                        $row_values[] = 'NULL';
                    } else {
                        $row_values[] = "'" . addslashes($value) . "'";
                    }
                }
                $values[] = "(" . implode(',', $row_values) . ")";
            }
            
            $sql .= implode(",\n", $values) . ";\n";
        }
        
        return $sql;
    }
}
