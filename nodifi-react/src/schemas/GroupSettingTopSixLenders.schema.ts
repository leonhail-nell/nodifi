import z from 'zod';

export const groupSettingTopSixLenderSchema = z
  .object({
    topSixLenders: z
      .object({
        address: z
          .object({
            streetNumber: z.string(),
            streetName: z.string(),
            streetType: z.string(),
            suburb: z.string(),
            state: z.string(),
            postcode: z.string(),
            country: z.string(),
            full: z.string(),
          })
          .nullable(),
        businessName: z.string(),
        id: z.number(),
        name: z.string(),
        slug: z.string(),
      })
      .array(),
  })
  .superRefine(({ topSixLenders }, ctx) => {
    console.log(topSixLenders);
    if (!topSixLenders || topSixLenders.length !== 6) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: 'Please select 6 lenders from the list.',
        path: ['topSixLenders'],
      });
    }
  });

export type GroupSettingTopSixLenderSchemaType = z.infer<typeof groupSettingTopSixLenderSchema>;
