# Changelog

All notable changes to `laravel-myinvois-middleware` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [0.1.0] - 2024-12-27

### Added
- Initial release
- `MyInvoisClient` with core API methods:
  - `createSession()` - Create middleware sessions
  - `submitDocuments()` - Submit e-invoices
  - `getSubmission()` - Get submission status
  - `getSubmissions()` - List submissions with filters
  - `validateTin()` - Validate Tax Identification Numbers
  - `getDocument()` - Get specific document details
  - `cancelDocument()` - Cancel submitted documents
- `MyInvois` Facade for static access
- `MyInvoisServiceProvider` with auto-discovery
- Configuration file with environment variable support
- Feature and unit tests
- MIT License
