```mermaid
    sequenceDiagram
    participant Client
    participant API
    participant MTN

    Client->>API: POST auth/reset-password
    API-->>Client: return accepted
    API->>MTN: POST opt
    MTN-->>Client: return opt
    Client->>API: Post /auth/verify-otp
    API-->>Client: return jwt 

```
