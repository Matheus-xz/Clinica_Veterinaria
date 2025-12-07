<?php

Class AnimalView {

    function ExibirAnimais()
    {
        $animalController = new AnimalController();
        $listaTodosAnimais = $animalController->Listar();

        for ($i=0; $i < count($listaTodosAnimais) ; $i++) { 
            echo "<div class='caixaAnimal'>
                    <a href='atendimento.html'>
                        <img src='images/{$listaTodosAnimais[$i]->Nome}.png'>    
                        <div>
                            <h1>{$listaTodosAnimais[$i]->Nome}</h1>
                            <p>{$listaTodosAnimais[$i]->Especie->Nome}</p>
                        </div>
                    </a>
                    </div>";
        }
    }
}
?>