# FoodShare Database ER Diagram

## Entities and Relationships

1. **users** (`user_id` PK) **1 : N** **donations** (`donor_id` FK)
   - One Donor can post many food donations.
2. **categories** (`category_id` PK) **1 : N** **donations** (`category_id` FK)
   - One Category can contain many food donations.
3. **donations** (`donation_id` PK) **1 : N** **requests** (`donation_id` FK)
   - One Donation can receive food collection requests.
4. **users** (`user_id` PK) **1 : N** **requests** (`receiver_id` FK)
   - One Receiver can send many food collection requests.

```mermaid
erDiagram
    users ||--o{ donations : "donates (donor_id)"
    categories ||--o{ donations : "categorizes (category_id)"
    donations ||--o{ requests : "receives (donation_id)"
    users ||--o{ requests : "submits (receiver_id)"

    users {
        int user_id PK
        varchar name
        varchar email UK
        varchar password
        varchar phone
        text address
        enum role
        timestamp created_at
    }

    categories {
        int category_id PK
        varchar category_name UK
    }

    donations {
        int donation_id PK
        int donor_id FK
        int category_id FK
        varchar food_name
        varchar quantity
        text description
        varchar location
        date expiry_date
        enum status
        timestamp created_at
    }

    requests {
        int request_id PK
        int donation_id FK
        int receiver_id FK
        text request_message
        enum request_status
        timestamp created_at
    }
```
