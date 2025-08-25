<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Aluno</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
        }
        .form-container {
            max-width: 800px;
            margin: 0 auto;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
        }
        .input-group {
            transition: all 0.3s ease;
        }
        .input-group:focus-within {
            transform: translateY(-2px);
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.2);
        }
        @media (max-width: 640px) {
            .grid-cols-2 {
                grid-template-columns: 1fr !important;
            }
        }
    </style>
    <link rel="stylesheet" href="../geral.css">
</head>
<body class="py-10 px-4">
    <div class="form-container bg-white p-8">
        <h1 class="text-3xl font-bold text-center text-gray-800 mb-2">Cadastro de Aluno</h1>
        <p class="text-center text-gray-600 mb-8">Preencha todos os campos obrigatórios</p>
        
        <form id="studentForm" class="space-y-6" action="../aluno/salvar" method="post" >
            <div id="cadastroAluno" >
    
                <!-- Nome -->
                <div class="input-group space-y-1">
                    <label for="name" class="block text-sm font-medium text-gray-700">Nome Completo *</label>
                    <input type="text" id="name" name="nome" required 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>
                <br>
                <!-- Linha 1 -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Data de Nascimento -->
                    <div class="input-group space-y-1">
                        <label for="birthDate" class="block text-sm font-medium text-gray-700">Data de Nascimento *</label>
                        <input type="date" id="birthDate" name="nascimento" required 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    </div>
    
                    <!-- Idade -->
                    <div class="input-group space-y-1">
                        <label for="age" class="block text-sm font-medium text-gray-700">Idade *</label>
                        <input type="number" id="age" name="idade" min="0" max="30" required 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    </div>
    
                    <!-- Sexo -->
                    <div class="input-group space-y-1">
                        <label for="gender" class="block text-sm font-medium text-gray-700">Sexo *</label>
                        <select id="gender" name="sexo" required 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            <option value="" selected disabled>Selecione</option>
                            <option value="Masculino">Masculino</option>
                            <option value="Feminino">Feminino</option>
                        </select>
                    </div>
                </div>
                <br>
                <!-- Linha 2 -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Endereço -->
                    <div class="input-group space-y-1">
                        <label for="address" class="block text-sm font-medium text-gray-700">Endereço *</label>
                        <input type="text" id="address" name="endereco" required 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    </div>
    
                    <!-- Bairro -->
                    <div class="input-group space-y-1">
                        <label for="neighborhood" class="block text-sm font-medium text-gray-700">Bairro *</label>
                        <input type="text" id="neighborhood" name="bairro" required 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    </div>
                </div>
                <br>
                <!-- Linha 3 -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Cor da Pele -->
                    <div class="input-group space-y-1">
                        <label for="skinColor" class="block text-sm font-medium text-gray-700">Cor da Pele *</label>
                        <select id="skinColor" name="cor" required 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            <option value="" selected disabled>Selecione</option>
                            <option value="Branco">Branco</option>
                            <option value="Pardo">Pardo</option>
                            <option value="Negro">Negro</option>
                            <option value="Indígena">Indígena</option>
                            <option value="Amarelo">Amarelo</option>
                            <option value="Prefiro não informar">Prefiro não informar</option>
                        </select>
                    </div>
    
                    <!-- Escola -->
                    <div class="input-group space-y-1">
                        <label for="school" class="block text-sm font-medium text-gray-700">Escola *</label>
                        <input type="text" id="school" name="escola" required 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    </div>
                </div>
                <br>
                <!-- Linha 4 -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Série -->
                    <div class="input-group space-y-1">
                        <label for="grade" class="block text-sm font-medium text-gray-700">Série *</label>
                        <select id="grade" name="serie" required 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            <option value="" selected disabled>Selecione</option>
                            <option value="Educação Infantil">Educação Infantil</option>
                            <option value="1º Ano">1º Ano</option>
                            <option value="2º Ano">2º Ano</option>
                            <option value="3º Ano">3º Ano</option>
                            <option value="4º Ano">4º Ano</option>
                            <option value="5º Ano">5º Ano</option>
                            <option value="6º Ano">6º Ano</option>
                            <option value="7º Ano">7º Ano</option>
                            <option value="8º Ano">8º Ano</option>
                            <option value="9º Ano">9º Ano</option>
                            <option value="1º Ano EM">1º Ano EM</option>
                            <option value="2º Ano EM">2º Ano EM</option>
                            <option value="3º Ano EM">3º Ano EM</option>
                        </select>
                    </div>
                    <!-- Quantos irmãos (condicional) -->
                    <div id="siblingsFields" class="input-group space-y-1">
                        <label for="siblingsCount" class="block text-sm font-medium text-gray-700">Quantos irmãos?</label>
                        <input type="number" id="siblingsCount" name="irmaos" min="0" value="0"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    </div>
                </div>
            </div>

            <div id="cadastroPais" style="display: none;" >
                <!-- Seção da Mãe -->
            <div class="parent-section border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-700 mb-4">Dados da Mãe</h2>
                
                <div class="grid grid-cols-1 gap-6">
                    <!-- Nome -->
                    <div class="input-group space-y-1">
                        <label for="motherName" class="block text-sm font-medium text-gray-700">Nome Completo *</label>
                        <input type="text" id="motherName" name="mae_nome" required 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Telefone -->
                        <div class="input-group space-y-1">
                            <label for="motherPhone" class="block text-sm font-medium text-gray-700">Telefone *</label>
                            <input type="tel" id="motherPhone" name="mae_telefone" required 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg"
                                placeholder="(00) 00000-0000">
                        </div>

                        <!-- Trabalho -->
                        <div class="input-group space-y-1">
                            <label for="motherJob" class="block text-sm font-medium text-gray-700">Profissão *</label>
                            <input type="text" id="motherJob" name="mae_trabalho" required 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Escolaridade -->
                        <div class="input-group space-y-1">
                            <label for="motherEducation" class="block text-sm font-medium text-gray-700">Escolaridade *</label>
                            <select id="motherEducation" name="mae_escolaridade" required 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                <option value="" selected disabled>Selecione</option>
                                <option value="Ensino Fundamental Incompleto">Ensino Fundamental Incompleto</option>
                                <option value="Ensino Fundamental Completo">Ensino Fundamental Completo</option>
                                <option value="Ensino Médio Incompleto">Ensino Médio Incompleto</option>
                                <option value="Ensino Médio Completo">Ensino Médio Completo</option>
                                <option value="Ensino Superior Incompleto">Ensino Superior Incompleto</option>
                                <option value="Ensino Superior Completo">Ensino Superior Completo</option>
                                <option value="Pós-graduação">Pós-graduação</option>
                                <option value="Mestrado">Mestrado</option>
                                <option value="Doutorado">Doutorado</option>
                            </select>
                        </div>

                        <!-- Religião -->
                        <div class="input-group space-y-1">
                            <label for="motherReligion" class="block text-sm font-medium text-gray-700">Religião *</label>
                            <input type="text" id="motherReligion" name="mae_religiao" required 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Seção do Pai -->
            <div class="parent-section">
                <br>
                <h2 class="text-xl font-semibold text-gray-700 mb-4">Dados do Pai</h2>
                
                <div class="grid grid-cols-1 gap-6">
                    <!-- Nome -->
                    <div class="input-group space-y-1">
                        <label for="fatherName" class="block text-sm font-medium text-gray-700">Nome Completo *</label>
                        <input type="text" id="fatherName" name="pai_nome" required 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Telefone -->
                        <div class="input-group space-y-1">
                            <label for="fatherPhone" class="block text-sm font-medium text-gray-700">Telefone *</label>
                            <input type="tel" id="fatherPhone" name="pai_telefone" required 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg"
                                placeholder="(00) 00000-0000">
                        </div>

                        <!-- Trabalho -->
                        <div class="input-group space-y-1">
                            <label for="fatherJob" class="block text-sm font-medium text-gray-700">Profissão *</label>
                            <input type="text" id="fatherJob" name="pai_trabalho" required 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Escolaridade -->
                        <div class="input-group space-y-1">
                            <label for="fatherEducation" class="block text-sm font-medium text-gray-700">Escolaridade *</label>
                            <select id="fatherEducation" name="pai_escolaridade" required 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                <option value="" selected disabled>Selecione</option>
                                <option value="Ensino Fundamental Incompleto">Ensino Fundamental Incompleto</option>
                                <option value="Ensino Fundamental Completo">Ensino Fundamental Completo</option>
                                <option value="Ensino Médio Incompleto">Ensino Médio Incompleto</option>
                                <option value="Ensino Médio Completo">Ensino Médio Completo</option>
                                <option value="Ensino Superior Incompleto">Ensino Superior Incompleto</option>
                                <option value="Ensino Superior Completo">Ensino Superior Completo</option>
                                <option value="Pós-graduação">Pós-graduação</option>
                                <option value="Mestrado">Mestrado</option>
                                <option value="Doutorado">Doutorado</option>
                            </select>
                        </div>

                        <!-- Religião -->
                        <div class="input-group space-y-1">
                            <label for="fatherReligion" class="block text-sm font-medium text-gray-700">Religião *</label>
                            <input type="text" id="fatherReligion" name="pai_religiao" required 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        </div>
                    </div>
                </div>
            </div>


            </div>

            <!-- Botões -->
            <div class="flex justify-end space-x-4 pt-4">
                <a href="../aluno/buscar" type="button" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                    Cancelar
                </a>                
                <button type="button" id="btcontinuar" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Continuar
                </button>
                <button type="submit" id="btsalvar" style="display: none;" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Salvar Cadastro
                </button>
            </div>
        </form>
    </div>

    <script>
         const btnAluno = document.getElementById('btcontinuar');
         const btnSalvar = document.getElementById('btsalvar');
         const pgAluno = document.getElementById('cadastroAluno');
         const pgPais = document.getElementById('cadastroPais');
         const allInput = document.getElementsByTagName('input');
         const allSelect = document.getElementsByTagName('input');
         const campoAluno = ['name','birthDate','age','gender','neighborhood','address','siblingsCount','grade','school','skinColor'];

         btnAluno.addEventListener('click',function(){
            for(let i=0; i<campoAluno.length; i++){
                if(document.getElementById(campoAluno[i]).value == "" ){
                    alert("todos os campos são se preenchimento obrigatorio!");
                    return;
                }
            }
            pgAluno.style.display = 'none';
            pgPais.style.display = 'block';
            this.style.display = 'none';
            btnSalvar.style.display = 'block';
         });
         btnSalvar.addEventListener('click',function(){

         })
        document.addEventListener('DOMContentLoaded', function() {
            // Calcular idade automaticamente baseada na data de nascimento
            const birthDateInput = document.getElementById('birthDate');
            const ageInput = document.getElementById('age');
            
            birthDateInput.addEventListener('change', function() {
                const birthDate = new Date(this.value);
                const today = new Date();
                
                let age = today.getFullYear() - birthDate.getFullYear();
                const monthDiff = today.getMonth() - birthDate.getMonth();
                
                if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                    age--;
                }
                
                if (age >= 0) {
                    ageInput.value = age;
                } else {
                    ageInput.value = '';
                }
            });

            // Validar idade se for informada manualmente
            ageInput.addEventListener('change', function() {
                const birthDate = new Date(birthDateInput.value);
                if (!birthDateInput.value || isNaN(birthDate.getTime())) return;
                
                const today = new Date();
                let calculatedAge = today.getFullYear() - birthDate.getFullYear();
                const monthDiff = today.getMonth() - birthDate.getMonth();
                
                if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                    calculatedAge--;
                }
                
                if (calculatedAge !== Number(this.value)) {
                    alert('A idade informada não corresponde à data de nascimento. Corrija um dos campos.');
                    this.focus();
                }
            });
        });
    </script>
</body>
</html>
