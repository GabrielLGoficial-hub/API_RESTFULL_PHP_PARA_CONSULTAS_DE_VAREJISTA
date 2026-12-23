# API RESTful de Consulta para Varejistas

API REST para consulta de catálogo de produtos, feita em PHP puro e pensada para ser **reutilizável**: cada varejista sobe a própria instância com seu banco e suas configurações, sem alterar o código.

> **Status:** em desenvolvimento. Ambiente Docker e banco de dados prontos; os endpoints abaixo são o contrato planejado e ainda não foram implementados.

## Especificações

| Tecnologia | Uso |
|---|---|
| PHP 8.6 | Linguagem, sem framework |
| Apache | Servidor web |
| MySQL 8.4 | Banco de dados |
| PDO | Acesso ao banco |
| Docker e Docker Compose | Ambiente de execução |

### Endpoints

| Método | Rota | Descrição | Status |
|---|---|---|---|
| `GET` | `/health` | Verifica se a API está no ar | Planejado |
| `GET` | `/produtos` | Lista produtos ativos, com filtros e paginação | Planejado |
| `GET` | `/produtos/{id}` | Retorna um produto ativo pelo ID | Planejado |

**Parâmetros de `GET /produtos`** (todos opcionais)

| Parâmetro | Tipo | Descrição |
|---|---|---|
| `nome` | texto | Busca por parte do nome |
| `sku` | texto | SKU exato |
| `categoria` | texto | Categoria exata |
| `marca` | texto | Marca exata |
| `preco_min` / `preco_max` | decimal | Faixa de preço |
| `pagina` | inteiro | Página desejada (padrão: 1) |
| `por_pagina` | inteiro | Itens por página (padrão: 20, máximo: 100) |

**Exemplo de resposta:** `GET /produtos?categoria=bebidas`

```json
{
  "dados": [
    {
      "id": 1,
      "sku": "CAF-500",
      "nome": "Café torrado 500 g",
      "descricao": null,
      "marca": "Marca Exemplo",
      "categoria": "bebidas",
      "preco": "18.90",
      "quantidade_estoque": 42
    }
  ],
  "paginacao": {
    "pagina": 1,
    "por_pagina": 20,
    "total": 1
  }
}
```

**Exemplo de erro**

```json
{
  "erro": {
    "codigo": "PRODUTO_NAO_ENCONTRADO",
    "mensagem": "Produto não encontrado."
  }
}
```

| Status HTTP | Quando ocorre |
|---|---|
| `200` | Consulta realizada; uma lista vazia também retorna `200` |
| `400` | Parâmetro inválido |
| `404` | Produto ou rota inexistente |
| `405` | Método não permitido na rota |
| `500` | Erro interno |

## Sobre o projeto

A API oferece somente leitura: o cadastro e a atualização dos produtos ficam a cargo do sistema do varejista, que alimenta a tabela `produtos`. Site, aplicativo ou terminal de consulta podem então usar a mesma fonte de dados.

### Como usar

**Pré-requisitos:** Git, Docker e Docker Compose.

1. Clone o repositório e entre na pasta:

   ```bash
   git clone https://github.com/GabrielLGoficial-hub/API_RESTFULL_PHP_PARA_CONSULTAS_DE_VAREJISTA.git
   cd API_RESTFULL_PHP_PARA_CONSULTAS_DE_VAREJISTA
   ```

2. Crie o arquivo de ambiente e troque as senhas:

   ```bash
   cp .env.example .env
   ```

   | Variável | Descrição |
   |---|---|
   | `MYSQL_ROOT_PASSWORD` | Senha do usuário root do MySQL |
   | `MYSQL_PASSWORD` | Senha do usuário usado pela API |

3. Suba os containers. O banco e a tabela `produtos` são criados automaticamente:

   ```bash
   docker compose up -d --build
   ```

A API responderá em `http://localhost:8080`. Quando os endpoints estiverem implementados:

```bash
curl "http://localhost:8080/produtos?categoria=bebidas&pagina=1"
```

Para encerrar, use `docker compose down`. Acrescentar `-v` também apaga os dados do banco.
