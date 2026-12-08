<x-layouts.base>

    <div class="container p-12 flex flex-col">

        <x-cart></x-cart>

        <h1 class="text-title-5 font-bold">Product Name</h1>

        <x-bread-crumb :items="['Home', 'Products', 'Product Name']"></x-bread-crumb>

        <div class="flex flex-col lg:flex-row justify-between">
            <div class="flex flex-col w-full lg:w-1/3">
                <x-carousel :images="[
                    '/products/product1.JPG',
                    '/products/product2.JPG',
                    '/products/product3.JPG'
                ]"></x-carousel>
            </div>
            
            <div class="flex flex-col lg:flex-row w-full lg:w-2/3 p-0 lg:p-8">
                
                <x-product-infos></x-product-infos>
                <x-product-actions></x-product-actions>
            </div>

        </div>

        <x-tabs></x-tabs>
    </div>    
 
</x-layouts.base>