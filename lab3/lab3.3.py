# 3. 
# # Python Program Reads all the lines from your text file into a list.
# Appends something crazy to each line in the list. " Ya mum!" is nicely innapropriate, if you're struggling for ideas.
# Writes all lines in that list into a new file.

myfile = "public_html/5015/lab3/Seuss.txt"
mylist = "public_html/5015/lab3/output.txt"


f = open(myfile, 'r')
lines = f.readlines()
f.close() 

# Open the output file with 'f' for writing
f = open(mylist, 'a')
for line in lines:
    addline = line.strip() + " Silly Seuss"  
    f.write("{}\n".format(addline))  
f.close()  
