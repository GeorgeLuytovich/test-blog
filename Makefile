-include .env

MYSQL_CONTAINER ?= blog-mysql
MYSQL_DATABASE ?= blog
MYSQL_ROOT_PASSWORD ?= root

MYSQL_EXEC = docker exec -i -e MYSQL_PWD=$(MYSQL_ROOT_PASSWORD) $(MYSQL_CONTAINER) mysql -uroot $(MYSQL_DATABASE)

.PHONY: migrate fixtures

migrate:
	@for file in $$(ls migrations/*.sql 2>/dev/null | sort); do \
		echo "Applying migration: $$file"; \
		$(MYSQL_EXEC) < "$$file" || exit 1; \
	done
	@echo "Migrations applied."

fixtures:
	@for file in $$(ls fixtures/*.sql 2>/dev/null | sort); do \
		echo "Applying fixture: $$file"; \
		$(MYSQL_EXEC) < "$$file" || exit 1; \
	done
	@echo "Fixtures applied."
