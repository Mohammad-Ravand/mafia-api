```mermaid
    sequenceDiagram
    participant Client
    participant API

    Client->>API: POST auth/login
    API-->>Client: return jwt

```
