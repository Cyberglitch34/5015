#2. Calculate the occurrences of ‘ATGTTG’ in “dna1.dat”. Save your output to “dna1-patternCount.txt”.

# Open and read the DNA sequence from the file
dnaIn = open("public_html/5015/lab4/dna1.dat")
contents = dnaIn.read()
dnaIn.close()

# Count occurrences of the specific pattern 'ATGTTG'
patternCount = contents.count("ATGTTG")

# Print the result
f = open("public_html/5015/lab4/dna1-patternCount.txt", "w")
f.write(f"There are {patternCount} occurances of ATGTTG.")
f.close()

