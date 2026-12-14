# Tema WordPress: Dra. Ana Carolina Mamede

O tema é gerado a partir do site em Astro. O visual das páginas é exatamente o mesmo.

## Gerar o tema

```bash
npm run tema
```

Cria `wordpress/build/carolina-mamede.zip`.

- `wordpress/theme/`: código PHP do tema (cabeçalho, rodapé, blog, leads, configurações)
- `scripts/wordpress-tema.mjs`: junta o PHP com as páginas, estilos, imagens, scripts e artigos do site em Astro

Sempre que mudar algo no site em Astro, rode `npm run tema` de novo e reenvie o .zip.

## Instalar no WordPress

1. **Aparência → Temas → Adicionar novo → Enviar tema**, escolha `carolina-mamede.zip` e clique em **Instalar agora**.
2. Clique em **Visualização em tempo real** para ver o site antes de ativar. Nada muda no site no ar.
3. Clique em **Ativar**. O tema:
   - cria as páginas institucionais (A Dra., Áreas, Obesidade, Diabetes, Tireoide, Menopausa, Colesterol, Consulta online, Material gratuito, Obrigado, Contato, Política de Privacidade) e a página Blog
   - cria as categorias do blog (Obesidade, Diabetes, Tireoide, Menopausa, Colesterol, Consulta)
   - define a página Blog como página de posts
   - se o blog ainda estiver vazio, muda os endereços para `/blog/nome-do-artigo/` e `/blog/categoria/area/`
   - não apaga nada. Páginas que já existem com o mesmo endereço são mantidas
4. No aviso que aparece no painel, clique em **Importar os 12 artigos como rascunho**. Revise cada um antes de publicar.
5. Preencha **Aparência → Personalizar → Dados do consultório**: endereço, horário, link do Google Maps, PDF do guia, e-mail que recebe os leads e ID do Google Analytics.

A página inicial do tema é usada mesmo que a página inicial atual tenha sido feita no Elementor. Para voltar ao site antigo, basta ativar o tema anterior.

## Publicar um artigo novo

**Posts → Adicionar novo**: título, texto (use **Título 2** para os subtítulos, que viram o índice "Neste artigo"), categoria e, se quiser, imagem destacada e resumo. O tempo de leitura é calculado sozinho. Para definir à mão, crie o campo personalizado `tempo_leitura`.

## Leads do guia gratuito

Cada cadastro do formulário fica em **Leads do guia** no painel, com nome, e-mail, WhatsApp, cidade, tema, origem da campanha (UTM) e o registro do consentimento LGPD. Um e-mail de aviso é enviado a cada cadastro. Em **Leads do guia → Exportar CSV** dá para baixar a planilha. Com a chave do Brevo preenchida, o lead também vai para a lista do Brevo.

## Editar as páginas institucionais

As páginas institucionais mostram o conteúdo pronto do site enquanto estiverem **sem conteúdo** no WordPress. Se escrever algo numa delas, o texto do WordPress passa a ser usado no lugar, com o cabeçalho e o rodapé do site.
