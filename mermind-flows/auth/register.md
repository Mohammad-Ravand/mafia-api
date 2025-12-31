```mermaid
    sequenceDiagram
    participant Client
    participant API
    participant MTN

    Client->>API: POST auth/register
    API-->>Client: return accepted 200
    API->> MTN: POST opt
    MTN -->> Client: return opt
    Client->> API: POST otp /auth/verify-otp
    API-->> Client: return verify-status

```
