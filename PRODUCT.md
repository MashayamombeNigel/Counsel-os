# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

Solo attorneys and small legal teams (a handful of lawyers plus paralegal/admin support) who review contracts and leases for clients. Their job: find the risks, obligations, and deadlines buried in a client's documents before something is missed, and turn them into tracked work. They currently hunt through folders, email threads, and manual notes. The landing page speaks to them first (confirmed 2026-12-13); technical reviewers are a secondary audience served by a clearly separate "how it's built" path.

## Product Purpose

CounselOS turns uploaded legal documents into structured, matter-scoped insight: summaries, risk flags, obligations, and deadlines. Those insights are directly actionable: a flagged deadline becomes a task in one click, and research questions are answered from the matter's own documents. Success: nothing important in a document goes unnoticed or untracked.

## Positioning

Matter intelligence, not a document store with legal branding, and not a chatbot bolted onto CRUD. Every AI feature is load-bearing: analysis feeds tasks, research is grounded only in the matter's uploaded documents. Built for small teams that full practice-management platforms price and scope out.

## Operating Context

Core flow: create a matter (client-scoped) → upload PDF/DOCX → background extraction + Gemini analysis → structured insights (summary, risks with severity, obligations, deadlines) → convert deadline to task → ask a grounded research question. Activity timeline audits uploads, status changes, and AI actions. Internal admin panel (Filament) surfaces failed processing jobs for retry.

## Capabilities and Constraints

- Stack: Laravel 12, PostgreSQL, Blade + Tailwind + Alpine, Gemini 2.5 Flash, database queue.
- Supported uploads: PDF and Word (DOCX).
- Public live demo with seeded dataset; credentials demo@counselos.test / password.
- Every AI output carries a disclaimer: review assistance for a qualified legal professional, not legal advice. This must appear on the landing page too.

## Brand Commitments

- Name: CounselOS. Logo assets: public/images/logo/ (mark + lockup, navy and white).
- Honest voice: it is a solo-built portfolio-grade MVP; never imply a company, customers, or usage numbers.

## Evidence on Hand

- The running app with a seeded demo matter (analyzed commercial lease, converted task, saved research answer) — the source for real product imagery.
- Open source repository: https://github.com/MashayamombeNigel/Counsel-os, Pest test suite, CI on every push.
- Absent, never fabricate: testimonials, customer logos, firm names, usage statistics, pricing, security/compliance certifications.

## Product Principles

1. Show the real product; every visual claim must be something the demo actually does.
2. Insight is only valuable when it becomes tracked work.
3. Grounded over general: answers come from the matter's own documents.
4. Honest about scope and about AI limits.
