# Create ijk.c from matrixTemplate.c and replace placeholders
cp matrixTemplate.c ijk.c
sed -i 's/#1/i/g' ijk.c
sed -i 's/#2/j/g' ijk.c
sed -i 's/#3/k/g' ijk.c

# Create ikj.c from matrixTemplate.c and replace placeholders
cp matrixTemplate.c ikj.c
sed -i 's/#1/i/g' ikj.c
sed -i 's/#2/k/g' ikj.c
sed -i 's/#3/j/g' ikj.c


# Create jik.c from matrixTemplate.c and replace placeholders
cp matrixTemplate.c jik.c
sed -i 's/#1/j/g' jik.c
sed -i 's/#2/i/g' jik.c
sed -i 's/#3/k/g' jik.c

# Create jki.c from matrixTemplate.c and replace placeholders
cp matrixTemplate.c jki.c
sed -i 's/#1/j/g' jki.c
sed -i 's/#2/k/g' jki.c
sed -i 's/#3/i/g' jki.c

# Create kij.c from matrixTemplate.c and replace placeholders
cp matrixTemplate.c kij.c
sed -i 's/#1/k/g' kij.c
sed -i 's/#2/i/g' kij.c
sed -i 's/#3/j/g' kij.c

# Create kji.c from matrixTemplate.c and replace placeholders
cp matrixTemplate.c kji.c
sed -i 's/#1/k/g' kji.c
sed -i 's/#2/j/g' kji.c
sed -i 's/#3/i/g' kji.c

# Loop through N values (3 to 10 in steps of 3)
for N in {1000..1000..1000}; do
    # Compile and run matrix.c for each variant 5 times with the current N
    for variant in ijk ikj jik jki kij kji; do
     echo "Running variant: $variant with N=$N" >> matrix.log
        cp $variant.c matrix.c
        gcc -DN=$N -o matrix matrix.c
        
        for i in {1..5}; do
            ./matrix 
        done
        
        # Log the completion of the variant for the current N value
        #echo "Completed running variant: $variant with N=$N" >> matrix3.log
    done
done

#echo "All variants for all N values have been completed!" >> matrix3.log
