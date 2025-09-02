<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\ProductModel;


class Product extends Component {
    public $listProducts = [];
    public $showModal = false;
    public $showModalDelete = false;


    public $id;

    public $name;

    //
    public $cost; 
    public $unit;


    public function mount() {
        $this->fetchData();
    }

    public function fetchData() {
        $this->listProducts = ProductModel::all();
        
    }

    public function openModal() {
        $this->showModal = true;
        $this->name = null;
        $this->cost = null;
        $this->unit = null;

    }

    public function closeModal() {
        $this->showModal = false;
    }

    public function save() {
        $product = new ProductModel();
        
        if($this->id){
            $product = ProductModel::find($this->id);
        }
        
        $product->name = $this->name;
        $product->cost = $this->cost;
        $product->unit = $this->unit;

        $product->save();



        $this->showModal = false;
        $this->id = null;

        $this->fetchData();
    }

    public function openModalDelete($id) {
        $this->showModalDelete = true;
        $this->id = $id;
    }

    public function openModalEdit($id) {
        $this->showModal = true;
        $this->id = $id;


        $product = ProductModel::find($id);

        $this->name = $product->name;
        $this->cost = $product->cost;
        $this->unit = $product->unit;


    }

    public function delete() {

        ProductModel::find($this->id)->delete();
        $this->fetchData();
        $this->closeModalDelete();
    }

    public function closeModalDelete() {
        $this->showModalDelete = false;
    }

    public function render() {
        return view('livewire.product');
    }



}