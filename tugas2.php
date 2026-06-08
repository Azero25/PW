<form method="GET">
    <input
    type="text"
    name="negara"
    placeholder="Nama Negara">
    <button>Cari</button>
</form>

<?php
    if(isset($_GET['negara']))
    {
        $negara = $_GET['negara'];
        $url = "https://restcountries.com/v3.1/name/".
        $negara;
        $response = file_get_contents($url);
        $data = json_decode($response);

        // Name County
        echo "<h2>".
        $data[0]->name->common.
        "</h2>";
        // Population
        echo "Populasi : ".
        number_format(
        $data[0]->population
        );
        echo "<br />";
        // Region
        echo "Region : ".
        $data[0]->region;
        echo "<br />";
        // Sub Region
        echo "Sub Region : ".
        $data[0]->subregion;
    }
?>