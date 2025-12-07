# Final Python Program for Lab 3.4 
# 1. Find Who Voted More Than Once
# 2. Find the Original Winner
# 3. Create a Tie and List the tied Winners

myfile = "public_html/5015/lab3/radishsurvey.txt"
counts = {}  # Create an empty dictionary with names of radish as key 
voted = []  # Create an empty list with the names of everyone who voted

f = open(myfile, 'r')
line = f.readline()
recNum = 0
voteCount = 0
maxVotes = 0
winners = []  # List to hold the winners
print("") # Empty line to space out info between the terminal line and actual outputed results
while line != "":
    recNum += 1
    line = line.strip()
    parts = line.split(' - ')
    name = parts[0].strip()
    vote = parts[1].strip()
    partV = vote.split()
    # Check for duplicate votes
    name = name.strip().capitalize().replace("  ", " ")

    if name in voted:  # Check if this person already voted
        print(name + " has already voted! Fraud Found!")
    else:
        voted.append(name)
        voteCount += 1

        # Process the votes only if it is valid
        voteCap = ""
        for part in partV:
            part = part.capitalize()
            voteCap += part + " "
        voteCap = voteCap.strip()
        
        if voteCap not in counts:
            counts[voteCap] = 1
        else:
            counts[voteCap] += 1

    line = f.readline()  # Read next record and return to while

# Print total votes for each category in the dictionary
print("Total Records Read:", recNum)  # Original Count
print("Valid Votes Total:", voteCount)  # Count after taking out duplicates
print("Original List of Names and Votes:")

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

# Print the original winner before tie adjustment
print("\nThe Winner is {} with {} votes.".format(", ".join(winners), maxVotes))
print("")


# For simulation of a tie
counts["Champion"] = 5  # Example to cause a tie
print("For simulation of tie change counts Champion to:", counts["Champion"])

# Re-evaluate maxVotes and winners after tie adjustment
maxVotes = 0
winners = []

for name in counts:
    count = counts[name]
    if count > maxVotes:
        maxVotes = count
        winners = [name]  # Start a new list of winners
    elif count == maxVotes:
        winners.append(name)  # Append to the list of winners

print("\nThe Tied Winners Are: {} With {} votes.".format(", ".join(winners), maxVotes))
f.close()
