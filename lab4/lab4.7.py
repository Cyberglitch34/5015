# 7. Python program to find the top 5 most frequent k=5 motifs in dna1.dat. Order your output and save it to “Top5Motifs.txt”.

from collections import Counter
# Open and read the DNA sequence from the file
dnaIn = open("public_html/5015/lab4/dna1.dat", "r")
contents = dnaIn.read().strip()
dnaIn.close()

# Find motif size 5
k = 5
motifs = Counter([contents[i:i+k] for i in range(len(contents)-k+1)])

# Get the top 5 most common motifs
top_5_motifs = motifs.most_common(5)

# Write the top 5 motifs to a file
f = open("public_html/5015/lab4/Top5Motifs.txt", "w")
f.write("The top 5 motifs are:\n")
for motif, count in top_5_motifs:
    f.write(f"{motif}: {count} occurrences\n")
f.close()
