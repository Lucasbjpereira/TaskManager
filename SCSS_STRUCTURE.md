# Estrutura SCSS do Projeto

## Visão Geral
Este projeto foi configurado para usar SCSS (Sass) como pré-processador CSS, removendo completamente o Tailwind CSS e criando uma estrutura modular e escalável.

## Estrutura de Diretórios

```
resources/scss/
├── app.scss                 # Arquivo principal que importa todos os módulos
├── abstracts/              # Variáveis, mixins e funções
│   ├── _variables.scss     # Variáveis globais (cores, tipografia, espaçamentos)
│   └── _mixins.scss        # Mixins reutilizáveis
├── base/                   # Estilos base e reset
│   ├── _reset.scss         # Reset CSS moderno
│   └── _typography.scss    # Estilos tipográficos base
├── components/             # Componentes reutilizáveis
│   ├── _buttons.scss       # Estilos para botões
│   ├── _forms.scss         # Estilos para formulários
│   └── _cards.scss         # Estilos para cards
├── layout/                 # Estruturas de layout
│   ├── _container.scss     # Container responsivo
│   └── _grid.scss          # Sistema de grid e flexbox
└── pages/                  # Estilos específicos de páginas
    └── _example.scss       # Exemplo de estilos de página
```

## Principais Recursos

### Variáveis Globais
- **Cores**: Sistema de cores consistente com variações
- **Tipografia**: Escalas de fonte e pesos
- **Espaçamentos**: Sistema de espaçamento padronizado
- **Breakpoints**: Pontos de quebra responsivos
- **Sombras e bordas**: Valores consistentes para UI

### Mixins Úteis
- **Media queries**: Breakpoints responsivos
- **Flexbox**: Utilitários para layout flexível
- **Botões**: Variações de estilo para botões
- **Cards**: Estilos base para componentes card
- **Formulários**: Estilos para elementos de formulário
- **Utilitários**: Helpers como `visually-hidden`, `clearfix`

### Componentes Base
- **Botões**: Múltiplas variações (primary, secondary, outline, etc.)
- **Formulários**: Estilos completos para inputs, selects, checkboxes
- **Cards**: Sistema flexível de cards com variações
- **Grid**: Sistema de grid responsivo com utilitários flexbox

## Como Usar

### Adicionando Novos Estilos
1. **Variáveis**: Adicione em `abstracts/_variables.scss`
2. **Mixins**: Adicione em `abstracts/_mixins.scss`
3. **Componentes**: Crie novos arquivos em `components/`
4. **Páginas**: Crie arquivos específicos em `pages/`

### Exemplo de Uso de Variáveis
```scss
.meu-componente {
  color: $primary-color;
  padding: $spacing-md;
  border-radius: $border-radius-md;
  box-shadow: $shadow-md;
}
```

### Exemplo de Uso de Mixins
```scss
.meu-botao {
  @include button-variant($primary-color, $white);
  @include button-size('md');
}

.meu-container {
  @include flex-center;
  @include respond-to('tablet') {
    flex-direction: column;
  }
}
```

## Compilação
- **Desenvolvimento**: `npm run dev`
- **Produção**: `npm run build`
- **Watch**: `npm run dev` (com hot-reload)

## Configuração Vite
O arquivo `vite.config.js` foi configurado para:
- Processar arquivos SCSS automaticamente
- Suporte a hot-reload durante desenvolvimento
- Otimização para produção

## Migração do Tailwind
- ✅ Tailwind CSS removido completamente
- ✅ Dependências atualizadas
- ✅ Arquivos Blade atualizados
- ✅ Estrutura SCSS modular criada
- ✅ Sistema de componentes implementado

## Próximos Passos
1. Personalize as variáveis em `_variables.scss` conforme sua identidade visual
2. Adicione novos componentes conforme necessário
3. Crie estilos específicos de páginas em `pages/`
4. Considere adicionar animações e transições personalizadas