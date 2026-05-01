+ Authentication

-> Register function
1. Validate all fields from client 
2. Create fields to the database
3. Return response to client 

-> Login function
1. Fields validation
2. Check if attempt fail 
3. Generate token
4. Return response 

-> Log out function
1. Delete user token 
2. Return response 

+ Post 

-> Read all records (index)
1. retrieves all data from database
2. return response 

-> Create data (store)
1. validation
2. get all data from client 
3. check condition which prevents a user submits a form but forget to attach an image then stores it inside storage->public->images folder
4. insert data (title, body, image_url) into the database
5. return response

-> Update field (update) takes request and id
1. find post using ModelClass::find($id) method
2. retrieve all data from client 
3. delete old image path and store new path back
4. update post 
5. return response

-> Delete record (destroy) takes id 
1. find post using ModelClass::find($id) built-in method 
2. if post is null, return response 
3. delete image_url from images folder 
4. delete the desire record 
5. return response 