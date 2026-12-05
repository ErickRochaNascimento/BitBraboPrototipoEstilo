# BitBrabo — Protótipo de Estilo (DOMjudge)

Protótipo de identidade visual "BitBrabo" para o DOMjudge: uma folha de estilo customizada que troca o verde padrão do sistema por azul e moderniza barra de navegação, botões, placar (scoreboard), cartões e listas de submissões, no estilo HackerRank.

## Sobre

O repositório contém uma cópia do `domserver` do DOMjudge — sistema de correção automática usado em maratonas de programação — com o acréscimo do tema BitBrabo. O trabalho autoral está em `domserver/webapp/public/css/custom/custom_style.css`, feito para ser aplicado como recurso customizado, sem modificar os arquivos originais do DOMjudge.

O tema define uma paleta azul (`#0066ff`, com variação de hover `#0052cc`), cantos arredondados, transições suaves e suporte a modo escuro, e aplica essa identidade à barra de navegação, aos botões de sucesso, ao placar, aos selos de problema e ao status "correct" (que deixa de ser verde e passa a ser azul).

## Funcionalidades

- Tema azul BitBrabo/HackerRank para o DOMjudge, aplicado por CSS customizado
- Barra de navegação escura com marca em destaque
- Botões, selos de status e resultados "correct" em azul, no lugar do verde padrão
- Placar (scoreboard) e tabelas de submissões com visual de cartões
- Suporte a modo escuro (`body.dark-mode`)

## Tecnologias

- CSS (tema customizado)
- PHP / Symfony (DOMjudge `domserver`, aplicação `webapp`)
- DOMjudge (sistema de maratona de programação)

## Estrutura

```
domserver/
├── webapp/
│   ├── public/
│   │   ├── css/
│   │   │   └── custom/
│   │   │       └── custom_style.css   # tema BitBrabo (azul, estilo HackerRank)
│   │   └── index.php
│   ├── src/         # código da aplicação DOMjudge (Symfony)
│   ├── templates/   # templates Twig
│   └── tests/
├── lib/             # utilitários do DOMjudge
├── sql/             # scripts de banco de dados
├── bin/
└── example_problems/  # problemas de exemplo (hello, boolfind, fltcmp)
gitignore
```

## Autor

**Erick Rocha Luciano Nascimento** — Análise e Desenvolvimento de Sistemas (IFBA)
- GitHub: https://github.com/ErickRochaNascimento
- LinkedIn: https://www.linkedin.com/in/erickrochanascimento
