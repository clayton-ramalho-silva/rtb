<h2>Novo contato recebido pelo site</h2>

<p><strong>Nome:</strong> {{ $data['name'] }}</p>
<p><strong>CNPJ:</strong> {{ $data['cnpj'] }}</p>
<p><strong>Whatsapp:</strong> {{ $data['whatsapp'] }}</p>
<p><strong>Telefone:</strong> {{ $data['telefone'] ?? 'Não informado' }}</p>
<p><strong>E-mail:</strong> {{ $data['email'] }}</p>
<p><strong>Mensagem:</strong></p>
<p>{{ $data['message'] }}</p>
