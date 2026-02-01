authentication rotues

-----------------------------------

path: api/auth/check-mobile
description: check if user exist or not

body:{}
response: {
  "status": true,
  "data": {
    "exists": true
  },
  "error": null
}


-----------------------------------


path: api/auth/send-otp
description: send otp to the mobile with sync way.


-----------------------------------

path: api/auth/register
description: register user in database

body: {
  "mobile": "09333884830",
  "first_name":"mohammad",
  "last_name":"ravand",
  "password":"password"
}
resposne: {
  "status": true,
  "data": [],
  "message": "user registered successfully",
  "error": null
}

-----------------------------------

path: api/auth/verify-otp
description: verify opt and login user with jwt 

body: {
  "mobile": "09333884830",
  "code": "218833"
}
response: {
  "status": true,
  "data": {
    "token": "1|HVLwNsAQNEape5fKt87NRdeLIPzlpi8EbvQBHVZrc007bd47",
    "token_type": "Bearer",
    "user": {
      "id": 1,
      "full_name": "mohammad ravand",
      "mobile": "09333884830"
    }
  },
  "message": "Phone verified successfully",
  "error": null
}


-----------------------------------

path: api/auth/login
description: login user with mobile and password

body: {
  "mobile": "09333884830",
  "password": "password"
}
response: {
  "status": true,
  "data": {
    "token": "2|i7DqWkmQOv9PLFb4iVuGg3USsH0q9BnDnT6DPEO73dead94a",
    "token_type": "Bearer",
    "user": {
      "id": 1,
      "first_name": null,
      "last_name": null,
      "full_name": "mohammad ravand",
      "mobile": "09333884830"
    }
  },
  "error": null
}













--------example------------


-----------------------------------

path: 
description: 

body: 
response: 
