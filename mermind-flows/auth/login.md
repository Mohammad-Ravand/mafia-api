```mermaid
    sequenceDiagram
    participant Client
    participant API
    participant MTN

    Client->>API: POST auth/login
    API-->>Client: return jwt
    Client->>MTN: send sms

```
