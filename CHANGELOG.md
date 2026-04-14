# Changelog

Toutes les modifications notables de ce projet seront documentées dans ce fichier.

Le format est basé sur [Keep a Changelog](https://keepachangelog.com/fr/1.0.0/),
et ce projet adhère à [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Ajouté
- Résolution multi-tenant via middleware
- Support des sous-domaines
- Support des headers HTTP personnalisés
- Driver de résolution personnalisable
- Publication du fichier de configuration
- Tests unitaires de base

## [1.0.0] - 2026-04-14

### Ajouté
- Version initiale du package
- Middleware ResolveTenantMiddleware
- Service Provider TenantResolverServiceProvider
- Classe principale TenantResolver
- Fichier de configuration tenant.php
