#4. Compose a Python program to generate a random DNA sequence with 10000 bases. Save your output to “dnaOut.txt”
import random
randomSeq = "".join([random.choice("ACGT") for _ in range(10000)])
print(randomSeq)

# Write the random generated DNA sequence to "dnaOut.txt"
f = open("public_html/5015/lab4/dnaOut.txt", "w")
f.write(f"The random generated DNA Sequence is:\n{randomSeq}")
f.close()
