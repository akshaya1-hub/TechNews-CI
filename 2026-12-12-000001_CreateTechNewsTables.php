<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;
use CodeIgniter\Database\Forge;
class CreateTechNewsTables extends Migration
{
    public function up()
    {
        $this->forge->addField(['id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],'name'=>['type'=>'VARCHAR','constraint'=>120],'email'=>['type'=>'VARCHAR','constraint'=>190,'unique'=>true],'password'=>['type'=>'VARCHAR','constraint'=>255],'role'=>['type'=>'VARCHAR','constraint'=>20,'default'=>'reader'],'created_at'=>['type'=>'DATETIME','null'=>true],'updated_at'=>['type'=>'DATETIME','null'=>true]]); $this->forge->addKey('id',true); $this->forge->createTable('users');
        $this->forge->addField(['id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],'name'=>['type'=>'VARCHAR','constraint'=>100],'slug'=>['type'=>'VARCHAR','constraint'=>120,'unique'=>true],'created_at'=>['type'=>'DATETIME','null'=>true],'updated_at'=>['type'=>'DATETIME','null'=>true]]); $this->forge->addKey('id',true); $this->forge->createTable('categories');
        $this->forge->addField(['id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],'user_id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true],'category_id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true],'title'=>['type'=>'VARCHAR','constraint'=>200],'slug'=>['type'=>'VARCHAR','constraint'=>220,'unique'=>true],'summary'=>['type'=>'TEXT'],'body'=>['type'=>'LONGTEXT'],'image'=>['type'=>'VARCHAR','constraint'=>255,'null'=>true],'status'=>['type'=>'VARCHAR','constraint'=>20,'default'=>'draft'],'published_at'=>['type'=>'DATETIME','null'=>true],'created_at'=>['type'=>'DATETIME','null'=>true],'updated_at'=>['type'=>'DATETIME','null'=>true]]); $this->forge->addKey('id',true); $this->forge->addKey('user_id'); $this->forge->addKey('category_id'); $this->forge->createTable('articles');
    }
    public function down() { $this->forge->dropTable('articles',true); $this->forge->dropTable('categories',true); $this->forge->dropTable('users',true); }
}
