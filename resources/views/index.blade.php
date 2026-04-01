@extends('layouts.main')

@section('title','Projeto Handix')

@section('content')

<div class="d-flex justify-content-between align-items-center">
    <h1 class="index-title m-0">Contatos:</h1>
    
    <a href="/contact/create" class="add-button btn btn-outline-success">
        Adicionar
    </a>
</div>

<form method="GET" >
    <div class="input-group mt-2 ">
        <input type="text" name="search" class="form-control" placeholder="Buscar por nome ou email...">
        <button class="btn btn-outline-secondary" type="submit">
            Buscar
        </button>
    </div>
</form>

<table class="table">
    <thead>
        <tr>
        <th scope="col">#</th>
        <th scope="col">Nome</th>
        <th scope="col">Email</th>
        <th scope="col">Telefone</th>
        <th scope="col">Observações</th>
        <th scope="col">Ação</th>
        </tr>
    </thead>
    <tbody id="contacts-table">
        <tr>
            <td colspan="6">Carregando...</td>
        </tr>
    </tbody>

   
    </tbody>
</table>
@endsection

<script>
    
        function loadContacts(search = '') {
            axios.get('/api/contacts', {
                params: { search: search }
            })
            .then(function (response) {
                const contacts = response.data;
                const table = document.getElementById('contacts-table');

                table.innerHTML = '';

                if (contacts.length === 0) {
                    table.innerHTML = `
                        <tr>
                            <td colspan="6">Nenhum dado encontrado!</td>
                        </tr>
                    `;
                    return;
                }

                contacts.forEach(contact => {
                    table.innerHTML += `
                        <tr>
                            <th>${contact.id}</th>
                            <td>${contact.name}</td>
                            <td>${contact.email}</td>
                            <td>${contact.phone ?? ''}</td>
                            <td>${contact.observation ?? ''}</td>
                            <td>
                                <a href="/contact/edit/${contact.id}">
                                    <x-fas-edit class="edit-icon"/>
                                </a>
                                <a onclick="deleteContact(${contact.id})" class="trash-icon">
                                    <x-bi-trash-fill/>
                                </a>
                            </td>
                        </tr>
                    `;
                });
            })
            .catch(function (error) {
                console.error(error);
            });
        }
    document.addEventListener('DOMContentLoaded', function () {

        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();

            const search = this.search.value;
            loadContacts(search);
        });

        loadContacts();
    });

    function deleteContact(id) {
        if (!confirm('Tem certeza que deseja excluir?')) return;

        axios.delete(`/api/contacts/${id}`)
            .then(() => {
                loadContacts();
            })
            .catch(err => console.error(err));
    }
</script>