<h1>Formulaire Etudiant</h1>

<form method="POST" action="/saveStudent">
    @csrf
    <label for="nom">Nom: </label>
    <input type="text" name="nom" placeholder="Entrew votre nom"> <br><br>
    <label for="prenom">Prenom: </label>
    <input type="text" name="prenom" placeholder="Entrew votre prenom"> <br><br>

    <label for="age">Age: </label>
    <input type="number" name="age" placeholder="Entrez votre age"> <br><br>

    <label for="telephone">Telephone: </label>
    <input type="tel" name="telephone" placeholder="Entrez votre telephone"> <br><br>
    <label for="sexe">Sexe: </label>
    <select name="sexe">
        <option value="" selected disabled hidden>Choisissez votre sexe</option>
        <option value="M">Masculin</option>
        <option value="F">Feminin</option>
    </select>

<button type="submit">ENREGISTRER</button>
</form>

@if(session('succes'))
    <div style="color: green; font-weight: bold;">
        {{ session('succes')  }}
    </div>
@endif

@if($errors -> any())

    <div style="color: red; font-weight: bold;">
        <ul>
            @foreach($errors -> all() as $error)
                <li>
                    {{ $error }}
                </li>
            @endforeach
        </ul>

    </div>

@endif
