<?php
$data= $request->validate([
    'product_id' => 'required|exists:products,id',
    'quantity' =>'required|integer|min:1',
]); 