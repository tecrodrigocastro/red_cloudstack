.PHONY: up bootstrap down reset logs shell smoke

up: ## Sobe o simulator em background
	docker compose up -d

bootstrap: up ## Cria o datacenter simulado e gera .env.local com as chaves
	bash scripts/bootstrap.sh

down: ## Para o container (mantem o estado)
	docker compose down

reset: ## Destroi o container e comeca do zero
	docker compose down -v
	rm -f .env.local

logs: ## Logs do management server
	docker compose logs -f cloudstack

shell: ## Shell dentro do container
	docker exec -it cloudstack-simulator bash

smoke: ## Chamadas de teste assinadas
	python3 scripts/cs_call.py listZones
	python3 scripts/cs_call.py listServiceOfferings
	python3 scripts/cs_call.py listTemplates templatefilter=all
