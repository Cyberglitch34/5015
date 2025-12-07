# Creating and Finding the Tie

myfile = "public_html/5015/lab3/radishsurvey.txt"
counts = {} # Initialize a dictionary to count votes for each radish variety
f = open(myfile, 'r')
# Initialize variables for record count and vote tracking
line = f.readline()
recNum = 0
maxVotes = 0
maxCount = 0
winner = ""

# Read through the file until the end
while line != "":
    recNum += 1  # Increment the record count
    line = line.strip()  # Remove leading/trailing whitespace
    parts = line.split(' - ')  # Split the line into name and vote
    name = parts[0].strip()  # Clean up the name
    vote = parts[1].strip()  # Clean up the vote
    partV = vote.split()  # Split the vote into parts

    # Capitalize each part of the vote
    voteCap = ""
    for part in partV:
        part = part.capitalize()  # Capitalize the first letter of each part
        voteCap = voteCap + part + " "  # Concatenate the parts
    voteCap = voteCap.strip()  # Remove trailing whitespace

    # Count the votes for each radish variety
    if voteCap not in counts:
        counts[voteCap] = 1  # First vote for this variety
    else:
        counts[voteCap] += 1  # Increment the vote count for this variety

    line = f.readline()  # Read the next record

# Simulate a tie by adding a fixed vote count for "Champion" since three other radishes already have tied votes of 72
counts["Champion"] = 5

# Determine the maximum number of votes received
for name in counts:  # Iterate through the counts dictionary
    count = counts[name]  # Get the vote count for the current variety
    if count > maxVotes:
        maxVotes = count  # Update maxVotes if the current count is higher 

# Print the maximum vote count
print("The max is:", str(maxVotes), "votes.")
print("Here are the list of all winners:")

# Find and print all varieties with the maximum votes
for name in counts:  # Iterate again to find all winners
    count = counts[name]
    if count == maxVotes:
        maxCount += 1  # Increment winner count
        print(name)  # Print the name of the winner

f.close()
