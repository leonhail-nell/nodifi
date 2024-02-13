import z from 'zod';

export const dependantsSchema = z.object({
  numberOfDependants: z.string().min(1, { message: 'Number of Dependants is required.' }),
  ageOfDependants: z.array(z.object({ age: z.string().min(1, { message: 'Age of Dependant is required.' }) })),
});

export type DependantsSchemaType = z.infer<typeof dependantsSchema>;
