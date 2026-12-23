# AgendaCorte VIP

Sistema em PHP 8+ e SQLite para agendamento online e gestão de barbearia. O cliente agenda pelo formulário do site; painel e cadastros estão sem senha para facilitar a avaliação. Interface responsiva com Tailwind CSS via CDN.

## Rodar localmente

Requisitos: PHP 8+ com PDO_SQLite e permissão de escrita na pasta `data/`.

```bash
php -S 127.0.0.1:8000 router.php
```

Acesse <http://127.0.0.1:8000>. Na primeira execução, as tabelas e dados demo são criados automaticamente.

## Agendamento pelo site

O painel financeiro inclui um gráfico responsivo Chart.js de faturamento mensal dos últimos 12 meses, calculado a partir dos atendimentos concluídos. O cliente seleciona serviço, profissional, data e horário no formulário público. A disponibilidade considera a duração do serviço e os conflitos existentes; o servidor verifica novamente antes de gravar. A página de confirmação tem um botão para compartilhar o comprovante pelo WhatsApp.

A página pública traz imagens originais otimizadas em WebP (`assets/barbershop-hero.webp` e `assets/barber-detail.webp`), com carregamento prioritário do hero, imagem secundária sob demanda e efeitos de interação discretos. O formulário e suas validações continuam sendo o fluxo de reserva.

## Confirmação e lembrete WhatsApp

O formulário oferece consentimento para receber confirmação e lembrete no WhatsApp. Para envio automático pela WhatsApp Cloud API da Meta, crie/preencha `data/.env.local` a partir de `.env.example` e proteja o arquivo com permissões `600`. Configure `WHATSAPP_TOKEN`, `WHATSAPP_PHONE_NUMBER_ID`, `META_GRAPH_VERSION` (padrão `v22.0`), `WHATSAPP_TEMPLATE_LANGUAGE` (padrão `pt_BR`), `WHATSAPP_CONFIRMATION_TEMPLATE` (padrão `appointment_confirmation`) e `WHATSAPP_REMINDER_TEMPLATE` (padrão `appointment_reminder`). Não publique tokens.

Cadastre e aprove pela Meta os templates de categoria utilidade em `pt_BR`, cada um com cinco parâmetros no corpo:

- `appointment_confirmation`: `Olá {{1}}, seu agendamento está confirmado! Serviço: {{2}}. Data: {{3}} às {{4}}. Profissional: {{5}}.`
- `appointment_reminder`: `Olá {{1}}! Lembrete: {{2}} em {{3}} às {{4}}, com {{5}}. Até breve!`

O lembrete é executado por `scripts/send_whatsapp_reminders.php`. Configure cron para rodar a cada minuto, usando o mesmo usuário do app:

```cron
* * * * * cd /caminho/agendacorte-vip && . data/.env.local && php scripts/send_whatsapp_reminders.php >> data/reminders.log 2>&1
```

A confirmação automatizada e o lembrete exigem consentimento, credenciais válidas, número habilitado e templates aprovados. Sem essas configurações, o agendamento continua funcionando e o cliente pode compartilhar o comprovante manualmente.

## Segurança e avaliação

Para facilitar testes, o painel administrativo **não pede senha**: qualquer pessoa com acesso à URL pode consultar, criar, cancelar e excluir agendamentos, além de editar os cadastros. Use esta configuração somente em demonstração/avaliação; não publique o sistema assim em produção. O arquivo SQLite fica em `data/`, bloqueado pelo `router.php` no servidor PHP integrado e pelo `.htaccess` em Apache. Para Nginx ou outro servidor, configure uma regra equivalente para negar acesso à pasta `data/`.
