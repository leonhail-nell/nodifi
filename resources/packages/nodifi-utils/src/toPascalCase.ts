import { camelCase, upperFirst } from 'lodash';

export const toPascalCase = (string: string) => upperFirst(camelCase(string));
