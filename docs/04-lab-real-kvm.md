# Do simulator para o lab real (KVM)

O simulator valida API, SDK e o plano de controle do app. Console, SSH, agente na VM, rede real e VMs que realmente ligam só no lab de verdade (veja [07-controle-da-vm.md](07-controle-da-vm.md)).

## Topologia mínima

Um lab compacto cabe em uma máquina: um management server, um host KVM e NFS servindo primary e secondary storage.

- Management server + MySQL
- Host KVM com agente do CloudStack
- NFS para primary e secondary storage
- Rede basic/flat para o primeiro lab (mais simples de entender)

## Versão

A última release estável que encontrei na pesquisa foi a **4.22.1.0 LTS** (26/05/2026). Há guias recentes usando a linha 4.23. Confira as release notes e a distribuição Linux suportada antes de instalar. O Apache distribui o CloudStack como código-fonte; os repositórios binários linkados pelo projeto são pacotes da comunidade.

## Cuidados

- Não exponha o management server na internet. Use VPN (WireGuard ou Tailscale) para o app acessar de fora
- Em NFS de lab é comum `rw,async,no_root_squash,no_subtree_check`; entenda as implicações de segurança e durabilidade antes de usar fora do lab
- Dê chaves de API de escopo mínimo ao app e ao MCP
- Não pegue URL de template de outra versão: use a que a doc da release indica

## Como usar o SDK nos dois ambientes

O SDK só precisa de `CLOUDSTACK_API_URL`, `CLOUDSTACK_API_KEY` e `CLOUDSTACK_SECRET_KEY`. Troque esses três valores para apontar do simulator para o lab. Mantenha a suíte de testes rodando contra o simulator e um conjunto pequeno de testes de integração manuais contra o lab.
