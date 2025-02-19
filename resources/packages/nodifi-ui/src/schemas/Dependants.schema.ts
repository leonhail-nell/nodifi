import z from 'zod';

export const dependantsSchema = z.object({
  numberOfDependants: z.string(),
  ageOfDependants: z.array(z.object({ age: z.string().min(0, { message: 'Age of Dependant is required.' }) })),
});

export type DependantsSchemaType = z.infer<typeof dependantsSchema>;
