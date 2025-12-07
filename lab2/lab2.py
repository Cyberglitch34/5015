import time
import sys
numPrime = 0

startTime = time.time()

def isprime(n, myfile):
    global numPrime
    if n == 1:
        print("1 is special")
        return False
    for x in range(2, n):
        if n % x == 0:
            return False
    myfile.write("{}\n".format(n))
    #print(n, "is a prime number")
    numPrime += 1  # Increment the count of primes found
    return True

myfile = open('primes.txt', 'w')
n = int(sys.argv[1])
for n in range(1,n):
    isprime(n,myfile)

myfile.close()

#print("Prime numbers up to :", n)

#print(f"Number of Primes found: {numPrime}")

endTime = time.time()

print(f"Start Time: {time.ctime(startTime)}")
print(f"End Time: {time.ctime(endTime)}")
print(f"Difference Time: {endTime - startTime:.2f} seconds")