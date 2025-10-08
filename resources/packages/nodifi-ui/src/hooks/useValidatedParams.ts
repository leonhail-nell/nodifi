import { useParams } from 'react-router-dom';

export type UseValidateParamsReturn<Key extends string = string> = {
  readonly [key in Key]: string;
};

export const useValidatedParams = <Param extends string>(
  requiredParams: Param[] | Param
): UseValidateParamsReturn<Param> => {
  const params = Array.isArray(requiredParams) ? requiredParams : [requiredParams];
  const routeParams = useParams();
  const validatedParams: Record<string, string> = {};

  for (const param of params) {
    const paramValue = routeParams[param];

    if (!paramValue) {
      throw new Error(`Missing required param: ${param}`);
    }

    validatedParams[param] = paramValue;
  }

  return validatedParams as UseValidateParamsReturn<Param>;
};
