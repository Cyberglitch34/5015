# Who Voted More Than Once

myfile = "public_html/5015/lab3/radishsurvey.txt"
voted = []  # Create an empty list with the names of everyone who voted

# Function that capitalizes the first letter of each word in the string
def capFirst(name):
    return ' '.join(part.capitalize() for part in name.split())

# Open the input file for reading
f = open(myfile, 'r')
recNum = 0  # Initialize record counter
duplicate_voters = []  # List to track duplicate voters

for line in f:
    line = line.strip()  # Remove leading/trailing whitespace
    if not line:  # Skip empty lines
        continue

    recNum += 1
    parts = line.split(' - ')

    name = parts[0].strip()  # Clean up the name
    name = capFirst(name)  # Capitalize the name

    # Check for duplicate votes
    if name in voted:
        print(name + " has already voted!")
        if name not in duplicate_voters:  # Add to duplicate list only once
            duplicate_voters.append(name)
    else:
        voted.append(name)

f.close()

# Print the total number of records read and the names of those who voted more than once
print("Total Records Read:", recNum)
print("The following people voted more than once:")
for name in duplicate_voters:
    print(name)
