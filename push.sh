#!/bin/bash



cd "$(dirname "$0")" || exit 1


msg="$1"
if [ -z "$msg" ]
then
    echo -n "Enter commit message: "
    read msg
fi

if [ -z "$msg" ]
then
    echo "Error: commit message cannot be empty."
    exit 1
fi


branch=$(git branch --show-current)
echo "User   : $(git config user.name)"
echo "Branch : $branch"


git add .


if git diff --cached --quiet
then
    echo "Nothing to commit. Your code is already up to date."
    exit 0
fi


git commit -m "$msg" && git push origin "$branch"


if [ $? -eq 0 ]
then
    echo "Done: code uploaded to GitHub (branch: $branch)."
else
    echo "Error: upload failed."
    exit 1
fi
