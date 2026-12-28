# `@stream` 🧪

Unlike the `@paginate` (and similar) directive, the `@stream` provides a uniform way to perform Offset/Limit and Cursor pagination of Eloquent/Query/Scout builders. Filtering and sorting are enabled by default via [`@searchBy`](@searchBy.md) and [`@sortBy`](@sortBy.md) directives.

> [!NOTE]
>
> The directive is experimental. The true cursor pagination is not implemented yet, limit/offset is used internally. Any feedback would be greatly appreciated.

[include:graphql-directive]: @stream
[//]: # (start: preprocess/6d07cdb5c8e4fc2e)
[//]: # (warning: Generated automatically. Do not edit.)

```graphql
"""
Splits list of items into the chunks and returns one chunk specified
by an offset or a cursor.
"""
directive @stream(
    """
    Overrides default searchable status.
    """
    searchable: Boolean

    """
    Overrides default sortable status.
    """
    sortable: Boolean

    """
    Overrides default source. Useful if the standard detection
    algorithm doesn't fit/work.
    """
    resolver: StreamResolver

    """
    Overrides default limit.
    """
    limit: Int

    """
    Overrides default unique key. Useful if the standard detection
    algorithm doesn't fit/work. By default, the directive will use
    the name of field with `ID!` type.
    """
    key: String
)
on
    | FIELD_DEFINITION

"""
Explicit resolver. Only one of fields allowed.
"""
input StreamResolver {
    model: StreamResolverModel
    relation: StreamResolverModelRelation
    resolver: StreamResolverResolver
}

input StreamResolverModel {
    """
    The class name of the model to query.
    """
    model: String!
}

input StreamResolverModelRelation {
    """
    The class name of the model to query.
    """
    model: String!

    """
    By default, match with the field name.
    """
    relation: String
}

input StreamResolverResolver {
    class: String!
    method: String
}
```

[//]: # (end: preprocess/6d07cdb5c8e4fc2e)

## Motivation

Out of the box, Laravel and, consequently, Lighthouse support the following pagination types:

* Page pagination (default) - page/size pagination with counting
* Simple pagination - page/size, but without counting at all
* Cursor pagination - previous/next only

Probably the most used "Page pagination" always performs counting of items, even if the count of items is not needed and not queried. For huge datasets counting may be extremely slow, especially with filtering/sorting. In a modern single-page application (SPA) we can query `count` only once to render pagination and then just navigate between pages.

Why not "Simple pagination" that does not perform counting? Well, Lighthouse (which just utilizes Laravel APIs) unfortunately does not provide a way to get a total count of items. Moreover, it will still use limit/offset, which is usually slower than the Cursor.

Another edge case: all paginator types have different GraphQL types and thus cannot be used in the same query. This means that if you need Page and Cursor pagination, you will need to create two fields.

Also, there is no Offset/Limit pagination out of the box, which may be preferred over page/size in some cases.

## How to use

Schema:

```graphql
type Query {
    test: [Object!]! @stream
}

type Object {
    id: ID!
    value: String
}
```

Query:

```graphql
query example(
    $limit: Int!,
    $offset: StreamOffset,
    $where: SearchByRootObject,
    $order: [SortByRootObject!],
) {
    objects(where: $where, order: $order, limit: $limit, offset: $offset) {
        items {
            id
            value
        }
        length
        navigation {
            previous
            current
            next
        }
    }
}
```

Offset/Limit pagination:

```json
{
    "limit": 10,
    "offset": 5,
    "where": null,
    "order": null
}
```

Cursor pagination:

```json
{
    "limit": 10,
    "offset": "... cursor string ...",
    "where": null,
    "order": null
}
```

## Resolver precedence

* Explicit via `resolver` argument
* Model (for the root query fields), based on the field return type name
* Relationship (for the type fields), based on the parent model and the field name
* Lighthouse default resolver (see [resolver precedence](https://lighthouse-php.com/master/the-basics/fields.html#resolver-precedence))

## Scout

To use Scout, you just need to add `@search` to an argument, the same as for `@paginate`.

```graphql
type Query {
    test(search: String! @search): [Object!]! @stream
}

type Object {
    id: ID!
    value: String
}
```

Keep in mind:

* There is no way to use limit/offset, so the directive converts them into page/size and then slices the results
* Some engines may perform counting (seems actual for `Database` only)
