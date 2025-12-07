# Lab 3.5 
myfile = "public_html/5015/lab3/radishsurvey.txt"
counts = {}  # Create an empty dictionary with names of radish as key 
voted = []  # Create an empty list with the names of everyone who voted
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
# Code to process the votes and count them
for name in counts: 
    count = counts[name]
    print(name + ': ' + str(count))

# Determine the winner by finding the max votes
for name in counts:
    count = counts[name]
    if count > maxVotes:
        maxVotes = count
        winners = [name]  # Start a new list of winners
    elif count == maxVotes:
        winners.append(name)  # Append to the list of winners

# Print the original winner
print("\nThe Winner is {} with {} votes.".format(", ".join(winners), maxVotes))
